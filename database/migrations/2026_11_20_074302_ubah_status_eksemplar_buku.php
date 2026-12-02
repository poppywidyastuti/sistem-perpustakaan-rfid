
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('eksemplar_bukus', function (Blueprint $table) {
            $table->enum('status_eksemplar', [
                'TERSEDIA',
                'DIPINJAM',
                'PERLU_PEMERIKSAAN',
                'RUSAK',
                'HILANG',
                'DALAM_PERBAIKAN',
                'NONAKTIF',
            ])->default('TERSEDIA')->change();
        });
    }

    public function down(): void
    {
        Schema::table('eksemplar_bukus', function (Blueprint $table) {
            $table->enum('status_eksemplar', [
                'TERSEDIA',
                'DIPINJAM',
                'PERLU_PEMERIKSAAN',
                'NONAKTIF',
            ])->default('TERSEDIA')->change();
        });
    }
};
