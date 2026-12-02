<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    protected $table = 'peminjamen';

    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'id_user',
        'id_eksemplar',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'tanggal_kembali',
        'status_peminjaman',
        'hari_terlambat',
        'denda',
        'status_denda',
        'tanggal_bayar_denda',
        'metode_pembayaran_denda',
        'metode_identifikasi',
        'keterangan_pengembalian',
    ];

    protected $casts = [
        'tanggal_pinjam'       => 'date',
        'tanggal_jatuh_tempo'  => 'date',
        'tanggal_kembali'      => 'date',
        'tanggal_bayar_denda'  => 'datetime',
        'hari_terlambat'       => 'integer',
        'denda'                => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }

    public function eksemplar()
    {
        return $this->belongsTo(
            EksemplarBuku::class,
            'id_eksemplar',
            'id_eksemplar'
        );
    }

    /**
     * Sinkronisasi keterlambatan dan denda.
     *
     * Aturan:
     * - Lewat jatuh tempo dan masih dipinjam → TERLAMBAT
     * - Denda = jumlah hari terlambat × Rp3.000
     * - Jika belum ada denda → BELUM_LUNAS
     * - Jika sudah LUNAS → status pembayaran tidak diubah
     * - Transaksi yang belum terlambat → tidak memiliki denda
     */
    public static function sinkronisasiTerlambatDanDenda(
        int $dendaPerHari = 3000
    ): void {
        $hariIni = Carbon::today();

        $list = self::whereNull('tanggal_kembali')
            ->whereIn('status_peminjaman', [
                'DIPINJAM',
                'TERLAMBAT',
            ])
            ->whereDate('tanggal_jatuh_tempo', '<', $hariIni)
            ->get();

        foreach ($list as $peminjaman) {

            $jatuhTempo = Carbon::parse(
                $peminjaman->tanggal_jatuh_tempo
            )->startOfDay();

            $hariTerlambat = $jatuhTempo->diffInDays($hariIni);

            if ($hariTerlambat <= 0) {
                continue;
            }

            $peminjaman->status_peminjaman = 'TERLAMBAT';
            $peminjaman->hari_terlambat = $hariTerlambat;
            $peminjaman->denda = $hariTerlambat * $dendaPerHari;

            /*
             * Jangan mengubah LUNAS kembali menjadi BELUM_LUNAS.
             */
            if ($peminjaman->status_denda !== 'LUNAS') {
                $peminjaman->status_denda = 'BELUM_LUNAS';
            }

            $peminjaman->save();
        }
    }
}
