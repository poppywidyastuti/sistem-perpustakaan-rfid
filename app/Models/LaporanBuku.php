<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanBuku extends Model
{
    use HasFactory;

    protected $table = 'laporan_bukus';

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_eksemplar',
        'id_peminjaman',
        'jenis_laporan',
        'kondisi_buku',
        'tingkat_kerusakan',
        'harga_penggantian',
        'alasan_harga',
        'sumber_laporan',
        'status_pembayaran',
        'tanggal_laporan',
        'kronologi',
        'foto_dokumentasi',
        'status_penanganan',
        'catatan_penanganan',
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
        'harga_penggantian' => 'decimal:2',
    ];

    public function eksemplarBuku()
    {
        return $this->belongsTo(
            EksemplarBuku::class,
            'id_eksemplar',
            'id_eksemplar'
        );
    }

    public function peminjaman()
    {
        return $this->belongsTo(
            Peminjaman::class,
            'id_peminjaman',
            'id_peminjaman'
        );
    }

    public function pembayaranPenggantian()
    {
        return $this->hasMany(
            PembayaranPenggantianBuku::class,
            'id_laporan_buku',
            'id'
        );
    }
}