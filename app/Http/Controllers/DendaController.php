<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    /**
     * DAFTAR DENDA
     */
    public function index(Request $request)
    {
        /*
         * Sinkronkan keterlambatan dan denda terlebih dahulu,
         * supaya halaman Denda selalu menggunakan data terbaru.
         */
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        $query = Peminjaman::with([
            'user',
            'eksemplar.buku'
        ])->where('denda', '>', 0);

        /*
         * Filter status denda.
         *
         * Default:
         * tampilkan semua denda yang belum lunas.
         */
        if ($request->filled('status_denda')) {

            $query->where(
                'status_denda',
                $request->status_denda
            );

        } else {

            $query->where(
                'status_denda',
                'BELUM_LUNAS'
            );
        }

        /*
         * Pencarian anggota / NIM / buku / kode buku.
         */
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('user', function ($user) use ($search) {

                    $user->where('nama', 'like', '%' . $search . '%')
                        ->orWhere('nim', 'like', '%' . $search . '%');

                })->orWhereHas(
                    'eksemplar.buku',
                    function ($buku) use ($search) {

                        $buku->where(
                            'judul',
                            'like',
                            '%' . $search . '%'
                        )->orWhere(
                            'kode_buku',
                            'like',
                            '%' . $search . '%'
                        );
                    }
                );
            });
        }

        $dendas = $query
            ->latest('tanggal_jatuh_tempo')
            ->get();

        /*
         * REKAP DENDA
         *
         * Semua angka diambil langsung dari tabel peminjamen.
         */
        $totalBelumLunas = Peminjaman::where(
            'status_denda',
            'BELUM_LUNAS'
        )->sum('denda');

        $totalLunas = Peminjaman::where(
            'status_denda',
            'LUNAS'
        )->sum('denda');

        $jumlahBelumLunas = Peminjaman::where(
            'status_denda',
            'BELUM_LUNAS'
        )->count();

        $jumlahLunas = Peminjaman::where(
            'status_denda',
            'LUNAS'
        )->count();

        return view('denda.index', compact(
            'dendas',
            'totalBelumLunas',
            'totalLunas',
            'jumlahBelumLunas',
            'jumlahLunas'
        ));
    }

    /**
     * BAYAR DENDA (Cash / QRIS)
     */
    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:CASH,QRIS',
        ], [
            'metode_pembayaran.required' => 'Pilih metode pembayaran.',
            'metode_pembayaran.in' => 'Metode pembayaran harus Cash atau QRIS.',
        ]);

        $peminjaman = Peminjaman::with([
            'user',
            'eksemplar.buku'
        ])->findOrFail($id);

        /*
         * Pastikan transaksi memang memiliki denda.
         */
        if (($peminjaman->denda ?? 0) <= 0) {
            return back()->withErrors([
                'denda' => 'Tidak ada denda pada transaksi ini.',
            ]);
        }

        /*
         * Jangan bayar dua kali.
         */
        if ($peminjaman->status_denda === 'LUNAS') {
            return back()->withErrors([
                'denda' => 'Denda sudah lunas.',
            ]);
        }

        $metode = $request->metode_pembayaran;

        /*
         * Tandai lunas + simpan metode pembayaran.
         */
        $peminjaman->update([
            'status_denda' => 'LUNAS',
            'tanggal_bayar_denda' => now(),
            'metode_pembayaran_denda' => $metode,
        ]);

        /*
         * Catat ke Audit Log.
         */
        AuditLog::create([
            'id_user' => session('user_id'),

            'aktivitas' => 'Mencatat pembayaran denda',

            'modul' => 'Denda',

            'keterangan' =>
                'Denda dilunasi untuk anggota "' .
                ($peminjaman->user->nama ?? '-') .
                '" buku "' .
                ($peminjaman->eksemplar->buku->judul ?? '-') .
                '". Nominal: Rp ' .
                number_format(
                    $peminjaman->denda,
                    0,
                    ',',
                    '.'
                ) .
                '. Metode: ' .
                $metode .
                '. ID peminjaman: ' .
                $peminjaman->id_peminjaman,

            'ip_address' => $request->ip(),
        ]);

        $labelMetode = $metode === 'QRIS' ? 'QRIS' : 'Cash';

        return back()->with(
            'success',
            'Denda Rp ' .
            number_format(
                $peminjaman->denda,
                0,
                ',',
                '.'
            ) .
            ' berhasil dilunasi via ' .
            $labelMetode .
            '.'
        );
    }
}
