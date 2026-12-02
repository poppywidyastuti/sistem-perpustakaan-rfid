<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RfidDevice extends Model
{
    protected $table = 'rfid_devices';

    protected $fillable = [
        'device_name',
        'device_code',
        'mode',

        // Status perangkat
        'last_seen_at',

        // Pemindaian terakhir
        'last_uid',
        'last_scan_type',
        'last_scan_status',
        'last_scan_name',
        'last_scan_at',

        // Transaksi terakhir yang berhasil
        'last_transaction_type',
        'last_transaction_status',
        'last_transaction_member',
        'last_transaction_book',
        'last_transaction_at',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
        'last_scan_at' => 'datetime',
        'last_transaction_at' => 'datetime',
    ];
}
