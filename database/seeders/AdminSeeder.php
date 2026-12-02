<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            [
                'username' => 'admin',
            ],
            [
                'nim' => null,
                'nama' => 'Administrator',
                'kelas' => null,
                'password' => Hash::make('admin'),
                'uid_kartu' => null,
                'role' => 'ADMIN',
                'status' => 'AKTIF',
            ]
        );
    }
}