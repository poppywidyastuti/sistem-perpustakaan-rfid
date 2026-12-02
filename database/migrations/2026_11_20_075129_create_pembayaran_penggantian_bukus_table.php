<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_penggantian_bukus', function (Blueprint $table) {
            $table->id('id_pembayaran_penggantian');

            $table->unsignedBigInteger('id_laporan_buku');

            $table->decimal('jumlah_bayar', 12, 2);

            $table->dateTime('tanggal_bayar');

            $table->enum('metode_pembayaran', [
                'TUNAI',
                'TRANSFER',
            ]);

            $table->string('nomor_transaksi')->nullable();

            $table->string('bukti_pembayaran')->nullable();

            $table->unsignedBigInteger('id_admin')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('id_laporan_buku')
                ->references('id')
                ->on('laporan_bukus')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_penggantian_bukus');
    }
};