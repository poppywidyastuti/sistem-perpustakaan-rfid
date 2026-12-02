
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Migration ini sebelumnya berisi duplikat
        // dari migration create_laporan_bukus_table.
        // Tabel laporan_bukus sudah dibuat oleh migration utama.
    }

    public function down(): void
    {
        // Tidak menghapus tabel karena tabel ini
        // dikelola oleh migration utama.
    }
};
