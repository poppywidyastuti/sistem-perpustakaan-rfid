<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $table = 'anggotas';

    protected $primaryKey = 'id_anggota';

    protected $fillable = [
        'nim',
        'nama',
        'kelas',
        'prodi',
        'angkatan',
        'email',
        'no_hp',
        'uid_kartu',
        'status',
        'status_anggota',
    ];

    protected function casts(): array
    {
        return [
            'angkatan' => 'integer',
        ];
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'id_anggota', 'id_anggota');
    }
}