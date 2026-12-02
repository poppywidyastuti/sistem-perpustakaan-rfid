<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PEMINJAMAN AKTIF
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        // Sinkron status terlambat + denda otomatis
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        $peminjamans = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ])
            ->whereIn(
                'status_peminjaman',
                ['DIPINJAM', 'TERLAMBAT']
            )
            ->latest()
            ->get();

        return view(
            'pengembalian.index',
            compact('peminjamans')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        // Sinkron status terlambat + denda otomatis
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        $peminjamans = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ])
            ->whereIn(
                'status_peminjaman',
                ['DIPINJAM', 'TERLAMBAT']
            )
            ->latest()
            ->get();

        return view(
            'pengembalian.create',
            compact('peminjamans')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES PENGEMBALIAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_peminjaman' =>
                'required|exists:peminjamen,id_peminjaman',

            'metode_identifikasi' =>
                'required|in:RFID,BARCODE,MANUAL',

            'uid_rfid' =>
                'nullable|string|max:255',

            'keterangan_pengembalian' =>
                'nullable|string',
        ]);


        /*
        |--------------------------------------------------------------------------
        | 1. AMBIL DATA PEMINJAMAN
        |--------------------------------------------------------------------------
        */

        $peminjaman = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ])->findOrFail(
            $validated['id_peminjaman']
        );


        /*
        |--------------------------------------------------------------------------
        | 2. CEK STATUS TRANSAKSI
        |--------------------------------------------------------------------------
        */

        if (
            $peminjaman->status_peminjaman ===
            'DIKEMBALIKAN'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_peminjaman' =>
                        'Buku tersebut sudah dikembalikan.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 3. CEK EKSEMPLAR
        |--------------------------------------------------------------------------
        */

        if (!$peminjaman->eksemplar) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_peminjaman' =>
                        'Data eksemplar buku tidak ditemukan.',
                ]);
        }


        /*
        |--------------------------------------------------------------------------
        | 4. VALIDASI RFID
        |--------------------------------------------------------------------------
        |
        | RFID digunakan untuk memastikan buku fisik yang dikembalikan
        | benar-benar merupakan eksemplar yang sedang dipinjam.
        |
        */

        if (
            $validated['metode_identifikasi'] ===
            'RFID'
        ) {

            /*
            | UID RFID wajib diisi
            */

            if (
                empty($validated['uid_rfid'])
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'uid_rfid' =>
                            'UID RFID buku wajib diisi jika menggunakan metode RFID.',
                    ]);
            }


            /*
            | Buku harus memiliki RFID
            */

            if (
                empty(
                    $peminjaman
                        ->eksemplar
                        ->uid_rfid
                )
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'uid_rfid' =>
                            'Buku yang dipinjam belum memiliki RFID. Gunakan BARCODE atau MANUAL untuk pengembalian.',
                    ]);
            }


            /*
            | RFID harus aktif
            */

            if (
                $peminjaman
                    ->eksemplar
                    ->status_rfid !==
                'AKTIF'
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'uid_rfid' =>
                            'RFID pada buku ini tidak dalam kondisi aktif. Lakukan pemeriksaan RFID terlebih dahulu.',
                    ]);
            }


            /*
            | RFID tercatat rusak
            */

            if (
                $peminjaman
                    ->eksemplar
                    ->kondisi_rfid ===
                'RUSAK'
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'uid_rfid' =>
                            'RFID pada buku ini tercatat rusak. Gunakan BARCODE atau MANUAL untuk pengembalian.',
                    ]);
            }


            /*
            | Bandingkan UID
            */

            $uidSeharusnya = strtoupper(
                trim(
                    $peminjaman
                        ->eksemplar
                        ->uid_rfid
                )
            );

            $uidDipindai = strtoupper(
                trim(
                    $validated['uid_rfid']
                )
            );


            /*
            | Buku tertukar
            */

            if (
                $uidDipindai !==
                $uidSeharusnya
            ) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'uid_rfid' =>
                            'BUKU TIDAK SESUAI. UID RFID yang dipindai tidak sesuai dengan eksemplar yang sedang dipinjam.',
                    ]);
            }
        }


        /*
        |--------------------------------------------------------------------------
        | 5. TENTUKAN TANGGAL KEMBALI
        |--------------------------------------------------------------------------
        */

        $tanggalKembali =
            now()->startOfDay();


        /*
        |--------------------------------------------------------------------------
        | 6. HITUNG KETERLAMBATAN
        |--------------------------------------------------------------------------
        */

        $tanggalJatuhTempo =
            $peminjaman
                ->tanggal_jatuh_tempo
                ->copy()
                ->startOfDay();

        $hariTerlambat = 0;

        if (
            $tanggalKembali->greaterThan(
                $tanggalJatuhTempo
            )
        ) {
            $hariTerlambat =
                (int) $tanggalJatuhTempo->diffInDays(
                    $tanggalKembali
                );
        }


        /*
        |--------------------------------------------------------------------------
        | 7. HITUNG DENDA
        |--------------------------------------------------------------------------
        |
        | Rp3.000 per hari keterlambatan.
        |
        */

        $denda =
            $hariTerlambat * 3000;


        /*
        |--------------------------------------------------------------------------
        | 8. TENTUKAN STATUS DENDA
        |--------------------------------------------------------------------------
        |
        | Buku terlambat:
        |   BELUM_LUNAS
        |
        | Buku tidak terlambat:
        |   BELUM_ADA
        |
        | Pengembalian buku tidak berarti denda sudah dibayar.
        |
        */

        $statusDenda =
            $denda > 0
                ? 'BELUM_LUNAS'
                : 'BELUM_ADA';


        /*
        |--------------------------------------------------------------------------
        | 9. SIMPAN PENGEMBALIAN
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $peminjaman,
            $validated,
            $tanggalKembali,
            $hariTerlambat,
            $denda,
            $statusDenda,
            $request
        ) {

            $peminjaman->update([
                'tanggal_kembali' =>
                    $tanggalKembali,

                'status_peminjaman' =>
                    'DIKEMBALIKAN',

                'hari_terlambat' =>
                    $hariTerlambat,

                'denda' =>
                    $denda,

                'status_denda' =>
                    $statusDenda,

                // Tidak menyentuh tanggal_bayar_denda
                // supaya catatan pembayaran sebelumnya tidak hilang

                'metode_identifikasi' =>
                    $validated['metode_identifikasi'],

                'keterangan_pengembalian' =>
                    $validated[
                        'keterangan_pengembalian'
                    ] ?? null,
            ]);


            /*
            |--------------------------------------------------------------------------
            | EKSEMPLAR KEMBALI TERSEDIA
            |--------------------------------------------------------------------------
            */

            $peminjaman
                ->eksemplar
                ->update([
                    'status_eksemplar' =>
                        'TERSEDIA',
                ]);


            /*
            |--------------------------------------------------------------------------
            | AUDIT LOG
            |--------------------------------------------------------------------------
            */

            AuditLog::create([
                'id_user' =>
                    session('user_id'),

                'aktivitas' =>
                    'Mencatat pengembalian buku',

                'modul' =>
                    'Pengembalian',

                'keterangan' =>
                    'Anggota "' .
                    ($peminjaman->user->nama ?? '-') .
                    '" mengembalikan buku "' .
                    ($peminjaman->eksemplar->buku->judul ?? '-') .
                    '" menggunakan metode ' .
                    $validated['metode_identifikasi'] .
                    '. Hari terlambat: ' .
                    $hariTerlambat .
                    '. Denda: Rp ' .
                    number_format(
                        $denda,
                        0,
                        ',',
                        '.'
                    ) .
                    '. Status denda: ' .
                    $statusDenda .
                    '. ID peminjaman: ' .
                    $peminjaman->id_peminjaman,

                'ip_address' =>
                    $request->ip(),
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | 10. REDIRECT
        |--------------------------------------------------------------------------
        */

        $pesan = 'Buku berhasil dikembalikan.';

        if ($denda > 0) {
            $pesan .=
                ' Denda Rp ' .
                number_format(
                    $denda,
                    0,
                    ',',
                    '.'
                ) .
                ' belum lunas.';
        } else {
            $pesan .=
                ' Tidak ada denda.';
        }

        return redirect()
            ->route('pengembalian.index')
            ->with(
                'success',
                $pesan
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT TANGGAL PINJAM & JATUH TEMPO
    |--------------------------------------------------------------------------
    */

    public function updateTanggalJatuhTempo(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_pinjam'      => ['required', 'date'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
        ], [
            'tanggal_pinjam.required'           => 'Tanggal pinjam wajib diisi.',
            'tanggal_jatuh_tempo.required'      => 'Tanggal jatuh tempo wajib diisi.',
            'tanggal_jatuh_tempo.after_or_equal'=> 'Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.',
        ]);

        $peminjaman = Peminjaman::with(['user', 'eksemplar.buku'])
            ->findOrFail($id);

        // Hanya boleh diedit selama status masih aktif
        if (!in_array($peminjaman->status_peminjaman, ['DIPINJAM', 'TERLAMBAT'], true)) {
            return redirect()
                ->route('pengembalian.index')
                ->with('error', 'Tanggal hanya dapat diubah untuk peminjaman yang masih aktif.');
        }

        $tanggalPinjamBaru = \Illuminate\Support\Carbon::parse($validated['tanggal_pinjam'])->startOfDay();
        $tanggalJatuhTempoBaru = \Illuminate\Support\Carbon::parse($validated['tanggal_jatuh_tempo'])->startOfDay();

        DB::transaction(function () use ($peminjaman, $tanggalPinjamBaru, $tanggalJatuhTempoBaru, $request) {
            $tanggalPinjamLama = $peminjaman->tanggal_pinjam
                ? \Illuminate\Support\Carbon::parse($peminjaman->tanggal_pinjam)->toDateString()
                : '-';

            $tanggalJatuhTempoLama = $peminjaman->tanggal_jatuh_tempo
                ? \Illuminate\Support\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->toDateString()
                : '-';

            // Update kedua tanggal
            $peminjaman->tanggal_pinjam       = $tanggalPinjamBaru->toDateString();
            $peminjaman->tanggal_jatuh_tempo  = $tanggalJatuhTempoBaru->toDateString();

            // Update status berdasarkan tanggal jatuh tempo baru
            $peminjaman->status_peminjaman = now()->startOfDay()->gt($tanggalJatuhTempoBaru)
                ? 'TERLAMBAT'
                : 'DIPINJAM';

            $peminjaman->save();

            AuditLog::create([
                'id_user'    => session('user_id'),
                'aktivitas'  => 'Mengubah tanggal pinjam & jatuh tempo peminjaman',
                'modul'      => 'Pengembalian',
                'keterangan' => 'Peminjaman ID ' . $peminjaman->id_peminjaman
                    . ' | Tanggal pinjam diubah dari ' . $tanggalPinjamLama . ' menjadi ' . $tanggalPinjamBaru->toDateString()
                    . ' | Tanggal jatuh tempo diubah dari ' . $tanggalJatuhTempoLama . ' menjadi ' . $tanggalJatuhTempoBaru->toDateString() . '.',
                'ip_address' => $request->ip(),
            ]);
        });

        // Sinkronkan status keterlambatan dan denda berdasarkan tanggal baru
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        return redirect()
            ->route('pengembalian.index')
            ->with('success', 'Tanggal pinjam dan tanggal jatuh tempo berhasil diperbarui.');
    }
}