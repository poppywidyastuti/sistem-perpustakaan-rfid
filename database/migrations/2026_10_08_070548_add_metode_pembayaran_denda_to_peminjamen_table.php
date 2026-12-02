<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            if (!Schema::hasColumn('peminjamen', 'metode_pembayaran_denda')) {
                $table->string('metode_pembayaran_denda', 20)
                    ->nullable()
                    ->after('tanggal_bayar_denda');
            }
        });
    }

    public function down(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            if (Schema::hasColumn('peminjamen', 'metode_pembayaran_denda')) {
                $table->dropColumn('metode_pembayaran_denda');
            }
        });
    }
};