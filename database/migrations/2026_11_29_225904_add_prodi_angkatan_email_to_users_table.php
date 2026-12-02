<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->nullable()->after('nama');
            }

            if (!Schema::hasColumn('users', 'prodi')) {
                $table->string('prodi')->nullable()->after('kelas');
            }

            if (!Schema::hasColumn('users', 'angkatan')) {
                $table->string('angkatan', 10)->nullable()->after('prodi');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('users', 'email') ? 'email' : null,
                Schema::hasColumn('users', 'prodi') ? 'prodi' : null,
                Schema::hasColumn('users', 'angkatan') ? 'angkatan' : null,
            ]));
        });
    }
};