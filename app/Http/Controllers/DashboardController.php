<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\EksemplarBuku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Sinkron status terlambat dan denda otomatis
        Peminjaman::sinkronisasiTerlambatDanDenda(3000);

        // =========================
        // STATISTIK BUKU
        // =========================
        $totalBuku = Buku::count();
        $totalEksemplar = EksemplarBuku::count();

        $bukuTersedia = EksemplarBuku::where(
            'status_eksemplar',
            'TERSEDIA'
        )->count();

        $sedangDipinjam = EksemplarBuku::where(
            'status_eksemplar',
            'DIPINJAM'
        )->count();

        $perluPemeriksaan = EksemplarBuku::where(
            'status_eksemplar',
            'PERLU_PEMERIKSAAN'
        )->count();

        // =========================
        // STATISTIK ANGGOTA
        // =========================
        $totalAnggota = User::where('role', 'ANGGOTA')->count();

        // =========================
        // STATISTIK RFID
        // =========================
        $sudahRfid = EksemplarBuku::whereNotNull('uid_rfid')
            ->where('uid_rfid', '!=', '')
            ->count();

        $belumRfid = EksemplarBuku::where(function ($q) {
            $q->whereNull('uid_rfid')
                ->orWhere('uid_rfid', '');
        })->count();

        $rfidAktif = EksemplarBuku::whereNotNull('uid_rfid')
            ->where('uid_rfid', '!=', '')
            ->where(function ($q) {
                $q->where('status_rfid', 'AKTIF')
                    ->orWhereNull('status_rfid')
                    ->orWhere('status_rfid', '');
            })->count();

        $rfidRusak = EksemplarBuku::where(
            'status_rfid',
            'RUSAK'
        )->count();

        $rfidPerluPemeriksaan = EksemplarBuku::where(
            'status_rfid',
            'PERLU_PEMERIKSAAN'
        )->count();

        $totalRfid = $sudahRfid;

        $rfidCoverage = $totalEksemplar > 0
            ? round(($sudahRfid / $totalEksemplar) * 100)
            : 0;

        // =========================
        // GRAFIK PIE 1: PEMINJAMAN BUKU
        // =========================
        $jumlahSedangDipinjam = Peminjaman::whereNull('tanggal_kembali')
            ->whereDate('tanggal_jatuh_tempo', '>=', Carbon::today())
            ->count();

        $jumlahTerlambat = Peminjaman::whereNull('tanggal_kembali')
            ->whereNotNull('tanggal_jatuh_tempo')
            ->whereDate('tanggal_jatuh_tempo', '<', Carbon::today())
            ->count();

        $jumlahSudahDikembalikan = Peminjaman::whereNotNull(
            'tanggal_kembali'
        )->count();

        $chartPeminjamanLabels = [
            'Sedang Dipinjam',
            'Terlambat',
            'Dikembalikan',
        ];

        $chartPeminjamanData = [
            $jumlahSedangDipinjam,
            $jumlahTerlambat,
            $jumlahSudahDikembalikan,
        ];

        // =========================
        // GRAFIK PIE 2: PENGEMBALIAN BUKU
        // =========================
        $pengembalianTepatWaktu = Peminjaman::whereNotNull('tanggal_kembali')
            ->whereColumn(
                'tanggal_kembali',
                '<=',
                'tanggal_jatuh_tempo'
            )->count();

        $pengembalianTerlambat = Peminjaman::whereNotNull('tanggal_kembali')
            ->whereColumn(
                'tanggal_kembali',
                '>',
                'tanggal_jatuh_tempo'
            )->count();

        $chartPengembalianLabels = [
            'Tepat Waktu',
            'Terlambat',
        ];

        $chartPengembalianData = [
            $pengembalianTepatWaktu,
            $pengembalianTerlambat,
        ];

        // =========================
        // PEMINJAMAN AKTIF
        // =========================
        $peminjamanAktif = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ])
            ->whereNull('tanggal_kembali')
            ->whereIn('status_peminjaman', [
                'DIPINJAM',
                'TERLAMBAT',
            ])
            ->latest('tanggal_pinjam')
            ->get();

        // =========================
        // GRAFIK PIE 3: DAFTAR BUKU DIPINJAM
        // =========================
        $jumlahBukuSedangDipinjam = $peminjamanAktif
            ->filter(function ($transaksi) {
                return $transaksi->eksemplar
                    && $transaksi->eksemplar->buku;
            })
            ->groupBy(function ($transaksi) {
                return $transaksi->eksemplar->buku->id_buku;
            })
            ->map(function ($transaksi) {
                return $transaksi->count();
            })
            ->sortDesc();

        $chartBukuDipinjamLabels = [];
        $chartBukuDipinjamData = [];

        foreach ($jumlahBukuSedangDipinjam->take(5) as $idBuku => $jumlah) {
            $buku = $peminjamanAktif
                ->first(function ($transaksi) use ($idBuku) {
                    return $transaksi->eksemplar
                        && $transaksi->eksemplar->buku
                        && $transaksi->eksemplar->buku->id_buku == $idBuku;
                });

            if ($buku) {
                $chartBukuDipinjamLabels[] =
                    $buku->eksemplar->buku->judul;

                $chartBukuDipinjamData[] = $jumlah;
            }
        }

        // =========================
        // KOLEKSI TERPOPULER
        // =========================
        $seluruhTransaksi = Peminjaman::with([
            'eksemplar.buku',
        ])->get();

        $jumlahPeminjamanPerBuku = $seluruhTransaksi
            ->filter(function ($transaksi) {
                return $transaksi->eksemplar
                    && $transaksi->eksemplar->buku;
            })
            ->groupBy(function ($transaksi) {
                return $transaksi->eksemplar->buku->id_buku;
            })
            ->map(function ($transaksi) {
                return $transaksi->count();
            })
            ->sortDesc();

        $koleksiTerpopuler = collect();

        foreach ($jumlahPeminjamanPerBuku->take(5) as $idBuku => $jumlah) {
            $buku = Buku::find($idBuku);

            if ($buku) {
                $buku->jumlah_peminjaman = $jumlah;
                $koleksiTerpopuler->push($buku);
            }
        }

        // =========================
        // KOLEKSI TERBARU
        // =========================
        $koleksiTerbaru = Buku::latest('created_at')
            ->take(5)
            ->get();

        // =========================
        // GRAFIK PEMINJAMAN 7 HARI
        // =========================
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);

            $chartLabels[] = $tanggal->translatedFormat('d M');

            $chartData[] = Peminjaman::whereDate(
                'tanggal_pinjam',
                $tanggal
            )->count();
        }

        // =========================
        // TRANSAKSI TERBARU
        // =========================
        $transaksiTerbaru = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ])
            ->latest('tanggal_pinjam')
            ->take(5)
            ->get();

        // =========================
        // DENDA DAN KETERLAMBATAN
        // =========================
        $peminjamanTerlambat = Peminjaman::with([
            'user',
            'eksemplar.buku',
        ])
            ->where('status_peminjaman', 'TERLAMBAT')
            ->whereNull('tanggal_kembali')
            ->latest('tanggal_jatuh_tempo')
            ->take(5)
            ->get();

        $totalTerlambat = Peminjaman::where(
            'status_peminjaman',
            'TERLAMBAT'
        )
            ->whereNull('tanggal_kembali')
            ->count();

        $totalDendaBelumLunas = Peminjaman::where(
            'status_denda',
            'BELUM_LUNAS'
        )->sum('denda');

        $totalDendaLunas = Peminjaman::where(
            'status_denda',
            'LUNAS'
        )->sum('denda');

        // =========================
        // CHART INVENTORY STATUS (DONUT)
        // =========================
        $inventoryStatusLabels = [
            'Tersedia',
            'Dipinjam',
            'Perlu Pemeriksaan',
            'Hilang / Rusak',
        ];

        $inventoryStatusData = [
            EksemplarBuku::where('status_eksemplar', 'TERSEDIA')->count(),
            EksemplarBuku::where('status_eksemplar', 'DIPINJAM')->count(),
            EksemplarBuku::where('status_eksemplar', 'PERLU_PEMERIKSAAN')->count(),
            EksemplarBuku::whereIn('status_eksemplar', ['RUSAK', 'HILANG'])->count(),
        ];

        // =========================
        // CHART INVENTORY PER JUDUL (BAR HORIZONTAL)
        // =========================
        $perJudul = EksemplarBuku::with('buku')
            ->get()
            ->groupBy(fn ($e) => $e->buku->judul ?? 'Tanpa Judul')
            ->map->count()
            ->sortDesc();

        $inventoryKategoriLabels = $perJudul->keys()->values()->all();
        $inventoryKategoriData   = $perJudul->values()->all();

        // =========================
        // TAMPILKAN DASHBOARD
        // =========================
        return view('welcome', compact(
            'totalBuku',
            'totalEksemplar',
            'bukuTersedia',
            'sedangDipinjam',
            'perluPemeriksaan',
            'totalAnggota',
            'totalRfid',
            'rfidAktif',
            'rfidRusak',
            'rfidPerluPemeriksaan',
            'sudahRfid',
            'belumRfid',
            'rfidCoverage',
            'chartLabels',
            'chartData',
            'chartPeminjamanLabels',
            'chartPeminjamanData',
            'chartPengembalianLabels',
            'chartPengembalianData',
            'chartBukuDipinjamLabels',
            'chartBukuDipinjamData',
            'koleksiTerpopuler',
            'koleksiTerbaru',
            'peminjamanAktif',
            'transaksiTerbaru',
            'peminjamanTerlambat',
            'totalTerlambat',
            'totalDendaBelumLunas',
            'totalDendaLunas',

            // variabel chart inventory baru
            'inventoryStatusLabels',
            'inventoryStatusData',
            'inventoryKategoriLabels',
            'inventoryKategoriData'
        ));
    }
}