<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\EksemplarBuku;
use App\Models\Peminjaman;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $peminjamanAktif = Peminjaman::whereIn(
            'status_peminjaman',
            ['DIPINJAM', 'TERLAMBAT']
        )->get();

        foreach ($peminjamanAktif as $peminjaman) {
            if (
                $peminjaman->tanggal_jatuh_tempo &&
                now()->startOfDay()->greaterThan(
                    $peminjaman->tanggal_jatuh_tempo
                        ->copy()
                        ->startOfDay()
                )
            ) {
                if ($peminjaman->status_peminjaman === 'DIPINJAM') {
                    $peminjaman->update([
                        'status_peminjaman' => 'TERLAMBAT',
                    ]);
                }
            }
        }

        $peminjamans = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ])
            ->latest()
            ->get();

        return view(
            'peminjaman.index',
            compact('peminjamans')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM TAMBAH PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $anggotas = User::where('role', 'ANGGOTA')
            ->where('status', 'AKTIF')
            ->orderBy('nama')
            ->get();

        $eksemplars = EksemplarBuku::with('buku')
            ->where('status_eksemplar', 'TERSEDIA')
            ->whereHas('buku', function ($query) {
                $query->where('status_buku', 'AKTIF');
            })
            ->orderBy('id_eksemplar')
            ->get();

        return view(
            'peminjaman.create',
            compact('anggotas', 'eksemplars')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | SIMPAN PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_eksemplar' => 'required|exists:eksemplar_bukus,id_eksemplar',
            'metode_identifikasi' => 'required|in:RFID,BARCODE,MANUAL',
        ]);

        $anggota = User::where('id_user', $validated['id_user'])
            ->where('role', 'ANGGOTA')
            ->first();

        if (!$anggota) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_user' =>
                        'User yang dipilih bukan anggota perpustakaan.',
                ]);
        }

        if ($anggota->status !== 'AKTIF') {
            return back()
                ->withInput()
                ->withErrors([
                    'id_user' =>
                        'Anggota tidak aktif dan tidak dapat melakukan peminjaman.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Maksimal 3 buku aktif
        |--------------------------------------------------------------------------
        */

        $jumlahDipinjam = Peminjaman::where(
            'id_user',
            $anggota->id_user
        )
            ->whereIn(
                'status_peminjaman',
                ['DIPINJAM', 'TERLAMBAT']
            )
            ->count();

        if ($jumlahDipinjam >= 3) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_user' =>
                        'Anggota sudah mencapai batas maksimal 3 buku yang sedang dipinjam.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Ambil eksemplar & cek status buku induk
        |--------------------------------------------------------------------------
        */

        $eksemplar = EksemplarBuku::with('buku')
            ->findOrFail($validated['id_eksemplar']);

        $buku = $eksemplar->buku;

        if (!$buku || strtoupper($buku->status_buku ?? 'AKTIF') !== 'AKTIF') {
            return back()
                ->withInput()
                ->with('error', 'Buku ini nonaktif (hilang/rusak) dan tidak dapat dipinjam.')
                ->withErrors([
                    'id_eksemplar' =>
                        'Buku ini nonaktif (hilang/rusak) dan tidak dapat dipinjam.',
                ]);
        }

        $statusEksemplar = strtoupper($eksemplar->status_eksemplar ?? '');

        if (
            in_array($statusEksemplar, ['HILANG', 'RUSAK', 'DIPINJAM', 'PERLU_PEMERIKSAAN']) ||
            $statusEksemplar !== 'TERSEDIA'
        ) {
            return back()
                ->withInput()
                ->with('error', 'Eksemplar tidak tersedia untuk dipinjam.')
                ->withErrors([
                    'id_eksemplar' =>
                        'Eksemplar tidak tersedia untuk dipinjam.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Buku rusak berat tidak dapat dipinjam
        |--------------------------------------------------------------------------
        */

        if ($eksemplar->kondisi_buku === 'RUSAK_BERAT') {
            return back()
                ->withInput()
                ->withErrors([
                    'id_eksemplar' =>
                        'Buku dalam kondisi rusak berat dan tidak dapat dipinjam.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validasi metode identifikasi
        |--------------------------------------------------------------------------
        */

        if ($validated['metode_identifikasi'] === 'RFID') {

            if (empty($eksemplar->uid_rfid)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'metode_identifikasi' =>
                            'Eksemplar buku ini belum memiliki RFID. Gunakan BARCODE/MANUAL atau pasang RFID terlebih dahulu.',
                    ]);
            }

            if ($eksemplar->status_rfid !== 'AKTIF') {
                return back()
                    ->withInput()
                    ->withErrors([
                        'metode_identifikasi' =>
                            'RFID pada eksemplar buku ini tidak dalam kondisi aktif.',
                    ]);
            }

            if ($eksemplar->kondisi_rfid === 'RUSAK') {
                return back()
                    ->withInput()
                    ->withErrors([
                        'metode_identifikasi' =>
                            'RFID pada eksemplar buku ini tercatat rusak.',
                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Tanggal pinjam dan jatuh tempo
        |--------------------------------------------------------------------------
        */

        $tanggalPinjam = now()->startOfDay();

        $tanggalJatuhTempo = $tanggalPinjam
            ->copy()
            ->addDays(3);

        /*
        |--------------------------------------------------------------------------
        | Simpan transaksi + ubah status eksemplar
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $anggota,
            $eksemplar,
            $validated,
            $tanggalPinjam,
            $tanggalJatuhTempo,
            $request
        ) {

            $peminjaman = Peminjaman::create([
                'id_user' => $anggota->id_user,
                'id_eksemplar' => $eksemplar->id_eksemplar,
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                'tanggal_kembali' => null,
                'status_peminjaman' => 'DIPINJAM',
                'hari_terlambat' => 0,
                'denda' => 0,
                'metode_identifikasi' =>
                    $validated['metode_identifikasi'],
                'keterangan_pengembalian' => null,
            ]);

            $eksemplar->update([
                'status_eksemplar' => 'DIPINJAM',
            ]);

            AuditLog::create([
                'id_user' => session('user_id'),
                'aktivitas' => 'Mencatat peminjaman buku',
                'modul' => 'Peminjaman',
                'keterangan' =>
                    'Anggota "' . $anggota->nama .
                    '" meminjam buku "' . $eksemplar->buku->judul .
                    '" menggunakan metode ' .
                    $validated['metode_identifikasi'] .
                    '. ID peminjaman: ' .
                    $peminjaman->id_peminjaman,
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()
            ->route('peminjaman.index')
            ->with(
                'success',
                'Peminjaman buku berhasil dicatat.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DETAIL PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'user',
            'eksemplar.buku',
        ]);

        return view(
            'peminjaman.show',
            compact('peminjaman')
        );
    }


    /*
    |--------------------------------------------------------------------------
    | FORM EDIT
    |--------------------------------------------------------------------------
    */

    public function edit(Peminjaman $peminjaman)
    {
        $anggotas = User::where('role', 'ANGGOTA')
            ->where('status', 'AKTIF')
            ->orderBy('nama')
            ->get();

        $eksemplars = EksemplarBuku::with('buku')
            ->where(function ($query) use ($peminjaman) {
                $query->where(function ($q) {
                    $q->where('status_eksemplar', 'TERSEDIA')
                        ->whereHas('buku', function ($b) {
                            $b->where('status_buku', 'AKTIF');
                        });
                })
                    ->orWhere(
                        'id_eksemplar',
                        $peminjaman->id_eksemplar
                    );
            })
            ->orderBy('id_eksemplar')
            ->get();

        return view(
            'peminjaman.edit',
            compact(
                'peminjaman',
                'anggotas',
                'eksemplars'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Peminjaman $peminjaman
    ) {
        $validated = $request->validate([
            'id_user' =>
                'required|exists:users,id_user',

            'id_eksemplar' =>
                'required|exists:eksemplar_bukus,id_eksemplar',

            'tanggal_pinjam' =>
                'required|date',

            'tanggal_jatuh_tempo' =>
                'required|date',

            'status_peminjaman' =>
                'required|in:DIPINJAM,DIKEMBALIKAN,TERLAMBAT',

            'metode_identifikasi' =>
                'required|in:RFID,BARCODE,MANUAL',
        ]);

        $anggota = User::where('id_user', $validated['id_user'])
            ->where('role', 'ANGGOTA')
            ->first();

        if (!$anggota) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_user' =>
                        'User yang dipilih bukan anggota perpustakaan.',
                ]);
        }

        if (
            Carbon::parse($validated['tanggal_jatuh_tempo'])
                ->lt(
                    Carbon::parse($validated['tanggal_pinjam'])
                )
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_jatuh_tempo' =>
                        'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal pinjam.',
                ]);
        }

        $eksemplarLama = $peminjaman->eksemplar;

        $eksemplarBaru = EksemplarBuku::with('buku')
            ->findOrFail($validated['id_eksemplar']);

        /*
        |--------------------------------------------------------------------------
        | Validasi eksemplar baru & status buku induk
        |--------------------------------------------------------------------------
        */

        if ($validated['status_peminjaman'] !== 'DIKEMBALIKAN') {
            $bukuBaru = $eksemplarBaru->buku;

            if (!$bukuBaru || strtoupper($bukuBaru->status_buku ?? 'AKTIF') !== 'AKTIF') {
                return back()
                    ->withInput()
                    ->with('error', 'Buku ini nonaktif (hilang/rusak) dan tidak dapat dipinjam.')
                    ->withErrors([
                        'id_eksemplar' =>
                            'Buku ini nonaktif (hilang/rusak) dan tidak dapat dipinjam.',
                    ]);
            }

            if (
                $eksemplarBaru->id_eksemplar !==
                $eksemplarLama->id_eksemplar
            ) {
                $statusBaru = strtoupper($eksemplarBaru->status_eksemplar ?? '');

                if (
                    in_array($statusBaru, ['HILANG', 'RUSAK', 'DIPINJAM', 'PERLU_PEMERIKSAAN']) ||
                    $statusBaru !== 'TERSEDIA'
                ) {
                    return back()
                        ->withInput()
                        ->with('error', 'Eksemplar tidak tersedia untuk dipinjam.')
                        ->withErrors([
                            'id_eksemplar' =>
                                'Eksemplar buku yang dipilih sedang tidak tersedia.',
                        ]);
                }

                if (
                    in_array(
                        $peminjaman->status_peminjaman,
                        ['DIPINJAM', 'TERLAMBAT']
                    )
                ) {
                    $eksemplarLama->update([
                        'status_eksemplar' => 'TERSEDIA',
                    ]);
                }
            }
        } elseif (
            $eksemplarBaru->id_eksemplar !==
            $eksemplarLama->id_eksemplar &&
            in_array(
                $peminjaman->status_peminjaman,
                ['DIPINJAM', 'TERLAMBAT']
            )
        ) {
            $eksemplarLama->update([
                'status_eksemplar' => 'TERSEDIA',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validasi RFID
        |--------------------------------------------------------------------------
        */

        if ($validated['metode_identifikasi'] === 'RFID') {

            if (empty($eksemplarBaru->uid_rfid)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'metode_identifikasi' =>
                            'Eksemplar buku yang dipilih belum memiliki RFID.',
                    ]);
            }

            if ($eksemplarBaru->status_rfid !== 'AKTIF') {
                return back()
                    ->withInput()
                    ->withErrors([
                        'metode_identifikasi' =>
                            'RFID pada eksemplar buku yang dipilih tidak aktif.',
                    ]);
            }

            if ($eksemplarBaru->kondisi_rfid === 'RUSAK') {
                return back()
                    ->withInput()
                    ->withErrors([
                        'metode_identifikasi' =>
                            'RFID pada eksemplar buku yang dipilih tercatat rusak.',
                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Buku rusak berat
        |--------------------------------------------------------------------------
        */

        if (
            $validated['status_peminjaman'] !== 'DIKEMBALIKAN' &&
            $eksemplarBaru->kondisi_buku === 'RUSAK_BERAT'
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_eksemplar' =>
                        'Buku dalam kondisi rusak berat dan tidak dapat dipinjam.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Status eksemplar
        |--------------------------------------------------------------------------
        */

        if (
            $validated['status_peminjaman'] === 'DIKEMBALIKAN'
        ) {

            $eksemplarBaru->update([
                'status_eksemplar' => 'TERSEDIA',
            ]);

        } elseif (
            in_array(
                $validated['status_peminjaman'],
                ['DIPINJAM', 'TERLAMBAT']
            )
        ) {

            $eksemplarBaru->update([
                'status_eksemplar' => 'DIPINJAM',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Update
        |--------------------------------------------------------------------------
        */

        $peminjaman->update([
            'id_user' => $validated['id_user'],
            'id_eksemplar' => $validated['id_eksemplar'],
            'tanggal_pinjam' => $validated['tanggal_pinjam'],
            'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
            'status_peminjaman' => $validated['status_peminjaman'],
            'metode_identifikasi' => $validated['metode_identifikasi'],
        ]);

        AuditLog::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Mengubah data peminjaman',
            'modul' => 'Peminjaman',
            'keterangan' =>
                'Mengubah transaksi peminjaman ID ' .
                $peminjaman->id_peminjaman,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with(
                'success',
                'Data peminjaman berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | HAPUS PEMINJAMAN
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Peminjaman $peminjaman
    ) {
        /*
        | Peminjaman aktif tidak boleh langsung dihapus.
        | Harus melalui proses pengembalian.
        */

        if (
            in_array(
                $peminjaman->status_peminjaman,
                ['DIPINJAM', 'TERLAMBAT']
            )
        ) {
            return back()
                ->withErrors([
                    'peminjaman' =>
                        'Peminjaman yang masih aktif tidak dapat dihapus. Proses pengembalian terlebih dahulu.',
                ]);
        }

        $idPeminjaman = $peminjaman->id_peminjaman;

        $peminjaman->delete();

        AuditLog::create([
            'id_user' => session('user_id'),
            'aktivitas' => 'Menghapus data peminjaman',
            'modul' => 'Peminjaman',
            'keterangan' =>
                'Menghapus transaksi peminjaman ID ' .
                $idPeminjaman,
            'ip_address' => request()->ip(),
        ]);

        return redirect()
            ->route('peminjaman.index')
            ->with(
                'success',
                'Data peminjaman berhasil dihapus.'
            );
    }
}