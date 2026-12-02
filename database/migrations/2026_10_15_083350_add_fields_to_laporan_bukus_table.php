
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporan_bukus', function (Blueprint $table) {
            $table->unsignedBigInteger('id_eksemplar')->after('id');
            $table->string('jenis_laporan', 20);
            $table->text('kronologi');
            $table->string('foto_dokumentasi')->nullable();
            $table->string('kondisi_buku', 30);
            $table->string('status_penanganan', 30)->default('dilaporkan');
            $table->text('catatan_penanganan')->nullable();
            $table->date('tanggal_laporan');
        });
    }

    public function down(): void
    {
        Schema::table('laporan_bukus', function (Blueprint $table) {
            $table->dropColumn([
                'id_eksemplar',
                'jenis_laporan',
                'kronologi',
                'foto_dokumentasi',
                'kondisi_buku',
                'status_penanganan',
                'catatan_penanganan',
                'tanggal_laporan',
            ]);
        });
    }
};
