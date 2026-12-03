<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Language::insert([
            [
                'name' => 'English',
                'code' => 'en',
                'flag_url' => 'https://flagcdn.com/w80/us.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Bahasa Indonesia',
                'code' => 'id',
                'flag_url' => 'https://flagcdn.com/w80/id.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Español',
                'code' => 'es',
                'flag_url' => 'https://flagcdn.com/w80/es.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Français',
                'code' => 'fr',
                'flag_url' => 'https://flagcdn.com/w80/fr.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '日本語',
                'code' => 'jp',
                'flag_url' => 'https://flagcdn.com/w80/jp.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '한국어',
                'code' => 'kr',
                'flag_url' => 'https://flagcdn.com/w80/kr.png',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}