
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE eksemplar_bukus
            MODIFY status_eksemplar
            ENUM(
                'TERSEDIA',
                'DIPINJAM',
                'PERLU_PEMERIKSAAN',
                'NONAKTIF'
            )
            NOT NULL DEFAULT 'TERSEDIA'
        ");
    }

    public function down(): void
    {
        DB::statement("
            UPDATE eksemplar_bukus
            SET status_eksemplar = 'TERSEDIA'
            WHERE status_eksemplar = 'NONAKTIF'
        ");

        DB::statement("
            ALTER TABLE eksemplar_bukus
            MODIFY status_eksemplar
            ENUM(
                'TERSEDIA',
                'DIPINJAM',
                'PERLU_PEMERIKSAAN'
            )
            NOT NULL DEFAULT 'TERSEDIA'
        ");
    }
};
