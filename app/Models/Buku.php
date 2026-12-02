<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'harga_buku',
        'sinopsis',
        'cover',
        'status_buku',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'harga_buku' => 'decimal:2',
    ];

    /**
     * Satu judul buku dapat memiliki banyak eksemplar fisik.
     */
    public function eksemplars()
    {
        return $this->hasMany(
            EksemplarBuku::class,
            'id_buku',
            'id_buku'
        );
    }

    /**
     * Accessor untuk mendapatkan URL lengkap cover buku.
     * Pemanggilan di Blade: {{ $buku->cover_url }}
     */
    public function getCoverUrlAttribute(): ?string
    {
        $raw = trim((string) ($this->cover ?? ''));
        if ($raw === '') {
            return null;
        }

        // URL penuh
        if (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://')) {
            return $raw;
        }

        // Sudah diawali storage/
        if (str_starts_with($raw, 'storage/')) {
            return asset($raw);
        }

        $candidates = [
            $raw,                                      // public/xxx
            'storage/' . ltrim($raw, '/'),             // public/storage/xxx
            'covers/' . basename($raw),                // public/covers/nama.jpg
            'storage/covers/' . basename($raw),        // public/storage/covers/nama.jpg
            'images/' . basename($raw),
            'uploads/' . basename($raw),
            'uploads/covers/' . basename($raw),
        ];

        foreach ($candidates as $path) {
            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        // Fallback terakhir (meski file belum ketemu)
        return asset('storage/' . ltrim($raw, '/'));
    }
}