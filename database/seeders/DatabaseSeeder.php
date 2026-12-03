<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Memanggil seeder akun user, bahasa, soal, dan kurikulum (sections & units) secara berurutan
        $this->call([
            UserSeeder::class,
            LanguageSeeder::class,
            QuestionSeeder::class, 
            LearningPathSeeder::class, 
        ]);
    }
}