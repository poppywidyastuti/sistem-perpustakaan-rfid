
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfid_devices', function (Blueprint $table) {
            $table->id();

            // Identitas perangkat
            $table->string('device_name')->default('Smart Library RFID');
            $table->string('device_code')->unique()->default('RFID-01');

            // Mode yang dikendalikan dari website
            $table->enum('mode', [
                'TRANSAKSI',
                'CEK_RFID',
                'STANDBY'
            ])->default('TRANSAKSI');

            // Status koneksi ESP32
            $table->timestamp('last_seen_at')->nullable();

            // Hasil pemindaian terakhir
            $table->string('last_uid')->nullable();
            $table->string('last_scan_type')->nullable();
            $table->string('last_scan_status')->nullable();
            $table->string('last_scan_name')->nullable();
            $table->timestamp('last_scan_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfid_devices');
    }
};
