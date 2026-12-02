<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EksemplarBuku extends Model
{
    protected $table = 'eksemplar_bukus';

    protected $primaryKey = 'id_eksemplar';

    protected $fillable = [
        'id_buku',
        'no_eksemplar',
        'uid_rfid',
        'status_rfid',
        'tanggal_pasang_rfid',
        'tanggal_pemeriksaan_rfid',
        'kondisi_rfid',
        'status_eksemplar',
        'kondisi_buku',
    ];

    protected $casts = [
        'tanggal_pasang_rfid' => 'datetime',
        'tanggal_pemeriksaan_rfid' => 'datetime',
    ];

    /**
     * Setiap eksemplar berasal dari satu judul buku.
     */
    public function buku()
    {
        return $this->belongsTo(
            Buku::class,
            'id_buku',
            'id_buku'
        );
    }

    /**
     * Satu eksemplar dapat memiliki banyak riwayat peminjaman.
     */
    public function peminjamans()
    {
        return $this->hasMany(
            Peminjaman::class,
            'id_eksemplar',
            'id_eksemplar'
        );
    }

    /**
     * Satu eksemplar dapat memiliki banyak laporan
     * kehilangan atau kerusakan.
     */
    public function laporanBukus()
    {
        return $this->hasMany(
            LaporanBuku::class,
            'id_eksemplar',
            'id_eksemplar'
        );
    }
}