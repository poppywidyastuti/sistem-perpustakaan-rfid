<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';

    protected $fillable = [
        'id_user',
        'aktivitas',
        'modul',
        'keterangan',
        'ip_address',
    ];

    /**
     * Audit log dibuat oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }
}