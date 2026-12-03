<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Admin dengan Level/XP Maksimal untuk Keperluan Testing & Manajemen
        User::create([
            'name' => 'Admin1',
            'email' => 'admin1@lingosphere.test',
            'password' => Hash::make('lingo123'),
            'role' => 'admin',
            'ui_language' => 'en',         // Sesuai kolom migrasi
            'learning_language' => 'en',   // Sesuai kolom migrasi
            'level' => 99,         // Level maksimal untuk bypass semua kunci fitur
            'xp' => 99999,         // XP berlimpah untuk keperluan pengujian
            'streak_count' => 0,   // Mulai dari 0, bertambah otomatis saat admin login untuk memantau kehadiran
        ]);

        // Akun User Biasa (Siswa/Pelajar) untuk Testing Belajar Bahasa
        User::create([
            'name' => 'Sofran',
            'email' => 'sofran@lingosphere.test',
            'password' => Hash::make('lingo123'),
            'role' => 'user',
            'ui_language' => 'en',         
            'learning_language' => 'en',   
            'level' => 1,
            'xp' => 0,
            'streak_count' => 0,
        ]);
    }
}