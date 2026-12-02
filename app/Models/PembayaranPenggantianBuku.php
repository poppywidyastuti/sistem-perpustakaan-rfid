<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranPenggantianBuku extends Model
{
    protected $table = 'pembayaran_penggantian_bukus';

    protected $primaryKey = 'id_pembayaran_penggantian';

    protected $fillable = [
        'id_laporan_buku',
        'jumlah_bayar',
        'tanggal_bayar',
        'metode_pembayaran',
        'nomor_transaksi',
        'bukti_pembayaran',
        'id_admin',
        'catatan',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_bayar' => 'datetime',
    ];

    public function laporanBuku()
    {
        return $this->belongsTo(
            LaporanBuku::class,
            'id_laporan_buku',
            'id'
        );
    }
}