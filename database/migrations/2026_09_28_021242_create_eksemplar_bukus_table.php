<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eksemplar_bukus', function (Blueprint $table) {
            $table->id('id_eksemplar');

            $table->unsignedBigInteger('id_buku');
            $table->string('no_eksemplar');

            // RFID langsung disimpan pada eksemplar fisik
            // NULL berarti buku belum memiliki RFID
            $table->string('uid_rfid')->nullable()->unique();

            $table->enum('status_rfid', [
                'BELUM_TERPASANG',
                'TERPASANG',
                'AKTIF',
                'PERLU_PEMERIKSAAN',
                'RUSAK'
            ])->default('BELUM_TERPASANG');

            $table->dateTime('tanggal_pasang_rfid')->nullable();
            $table->dateTime('tanggal_pemeriksaan_rfid')->nullable();

            $table->enum('kondisi_rfid', [
                'BAIK',
                'RUSAK'
            ])->nullable();

            $table->enum('status_eksemplar', [
                'TERSEDIA',
                'DIPINJAM',
                'PERLU_PEMERIKSAAN'
            ])->default('TERSEDIA');

            $table->enum('kondisi_buku', [
                'BAIK',
                'RUSAK_RINGAN',
                'RUSAK_BERAT'
            ])->default('BAIK');

            $table->timestamps();

            $table->foreign('id_buku')
                ->references('id_buku')
                ->on('bukus')
                ->cascadeOnDelete();

            $table->unique([
                'id_buku',
                'no_eksemplar'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eksemplar_bukus');
    }
};