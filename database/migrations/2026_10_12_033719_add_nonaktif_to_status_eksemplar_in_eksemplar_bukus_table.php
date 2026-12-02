
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_bukus', function (Blueprint $table) {
            $table->unsignedBigInteger('id_peminjaman')
                ->nullable();

            $table->string('tingkat_kerusakan', 20)
                ->nullable();

            $table->decimal('harga_penggantian', 12, 2)
                ->nullable();

            $table->text('alasan_harga')
                ->nullable();

            $table->string('sumber_laporan', 30)
                ->default('ADMIN');

            $table->string('status_pembayaran', 30)
                ->default('BELUM_DITETAPKAN');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_bukus', function (Blueprint $table) {
            $table->dropColumn([
                'id_peminjaman',
                'tingkat_kerusakan',
                'harga_penggantian',
                'alasan_harga',
                'sumber_laporan',
                'status_pembayaran',
            ]);
        });
    }
};
