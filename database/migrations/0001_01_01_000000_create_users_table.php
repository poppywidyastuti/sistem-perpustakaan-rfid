<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id('id_user');

            $table->string('nim')->nullable()->unique();
            $table->string('nama');
            $table->string('kelas')->nullable();

            $table->string('username')->unique();
            $table->string('password');

            $table->string('uid_kartu')->nullable()->unique();

            $table->enum('role', ['ADMIN', 'ANGGOTA'])
                ->default('ANGGOTA');

            $table->enum('status', ['AKTIF', 'NONAKTIF'])
                ->default('AKTIF');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};