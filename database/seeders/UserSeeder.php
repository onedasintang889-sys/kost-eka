<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun awal, hanya dibuat jika belum ada (password yang sudah diganti tidak di-reset).
        // Di hosting, isi variabel ADMIN_PASSWORD supaya tidak memakai password default.
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator',
                'email' => 'admin@kosteka.local',
                'password' => env('ADMIN_PASSWORD') ?: 'admin123',
                'role' => 'owner',
            ]
        );
    }
}
