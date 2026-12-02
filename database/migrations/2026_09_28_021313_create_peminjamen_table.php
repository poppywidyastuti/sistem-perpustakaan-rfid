<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->id('id_peminjaman');

            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_eksemplar');

            $table->date('tanggal_pinjam');
            $table->date('tanggal_jatuh_tempo');
            $table->date('tanggal_kembali')->nullable();

            $table->enum('status_peminjaman', [
                'DIPINJAM',
                'TERLAMBAT',
                'DIKEMBALIKAN'
            ])->default('DIPINJAM');

            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->unsignedInteger('denda')->default(0);

            $table->enum('metode_identifikasi', [
                'RFID',
                'BARCODE',
                'MANUAL'
            ])->default('MANUAL');

            $table->text('keterangan_pengembalian')->nullable();

            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('id_eksemplar')
                ->references('id_eksemplar')
                ->on('eksemplar_bukus')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};