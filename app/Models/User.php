<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nim',
        'nama',
        'kelas',
        'no_hp',
        'username',
        'password',
        'uid_kartu',
        'role',
        'status',
    ];

    protected $hidden = [
        'password',
    ];

    public function peminjamans()
    {
        return $this->hasMany(
            Peminjaman::class,
            'id_user',
            'id_user'
        );
    }

    public function auditLogs()
    {
        return $this->hasMany(
            AuditLog::class,
            'id_user',
            'id_user'
        );
    }
}
