<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('peminjamen', function (Blueprint $table) {
        $table->string('status_denda', 20)->default('BELUM_ADA')->after('denda');
        // BELUM_ADA | BELUM_LUNAS | LUNAS
        $table->timestamp('tanggal_bayar_denda')->nullable()->after('status_denda');
    });
}

public function down(): void
{
    Schema::table('peminjamen', function (Blueprint $table) {
        $table->dropColumn(['status_denda', 'tanggal_bayar_denda']);
    });
}
};
