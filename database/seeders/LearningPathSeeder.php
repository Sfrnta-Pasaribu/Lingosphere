<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\Unit;
use Illuminate\Support\Facades\Schema;

class LearningPathSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        Unit::truncate();
        Section::truncate();

        Schema::enableForeignKeyConstraints();

        // --- BAGIAN 1: DASAR-DASAR (A1 Rookie) ---
        $section1 = Section::create([
            'title' => 'Bagian 1: Dasar-dasar',
            'description' => 'Pelajari kata, frasa, dan konsep tata bahasa untuk interaksi sangat mendasar.',
            'order' => 1,
        ]);

        $section1->units()->createMany([
            ['language_code' => 'id', 'title' => 'Unit 1: Sapaan & Perkenalan', 'description' => 'Belajar cara menyapa dan memperkenalkan diri.', 'order' => 1],
            ['language_code' => 'id', 'title' => 'Unit 2: Objek & Makanan', 'description' => 'Mengenal nama-nama benda dan makanan di sekitar.', 'order' => 2],
            ['language_code' => 'id', 'title' => 'Unit 3: Keluarga & Anggota', 'description' => 'Menyebutkan anggota keluarga dan hubungan personal.', 'order' => 3],
        ]);

        // --- BAGIAN 2: PERCAKAPAN SEHARI-HARI (A1 Beginner) ---
        $section2 = Section::create([
            'title' => 'Bagian 2: Percakapan Sehari-hari',
            'description' => 'Mulai merangkai kalimat yang lebih panjang untuk aktivitas harian.',
            'order' => 2,
        ]);

        $section2->units()->createMany([
            ['language_code' => 'id', 'title' => 'Unit 1: Aktivitas Harian', 'description' => 'Membicarakan rutinitas dan kegiatan sehari-hari.', 'order' => 1],
            ['language_code' => 'id', 'title' => 'Unit 2: Waktu & Tanggal', 'description' => 'Menyebutkan hari, jam, dan waktu dalam percakapan.', 'order' => 2],
            ['language_code' => 'id', 'title' => 'Unit 3: Hobi & Ketertarikan', 'description' => 'Membicarakan hal-hal yang disukai dan hobi.', 'order' => 3],
        ]);

        // --- BAGIAN 3: BEPERGIAN & KOTA (A2 Elementary) ---
        $section3 = Section::create([
            'title' => 'Bagian 3: Bepergian & Kota',
            'description' => 'Kuasai kosakata navigasi, transportasi, dan berbelanja di tempat umum.',
            'order' => 3,
        ]);

        $section3->units()->createMany([
            ['language_code' => 'id', 'title' => 'Unit 1: Transportasi Umum', 'description' => 'Cara menanyakan arah dan kendaraan umum.', 'order' => 1],
            ['language_code' => 'id', 'title' => 'Unit 2: Belanja & Harga', 'description' => 'Bertransaksi dan menanyakan harga barang.', 'order' => 2],
            ['language_code' => 'id', 'title' => 'Unit 3: Di Hotel & Restoran', 'description' => 'Memesan kamar hotel dan memesan makanan formal.', 'order' => 3],
        ]);

        // --- BAGIAN 4: MENENGAH & OPINI (B1 Intermediate) ---
        $section4 = Section::create([
            'title' => 'Bagian 4: Menengah & Opini',
            'description' => 'Mulai mengekspresikan pendapat, perasaan, dan cerita masa lalu.',
            'order' => 4,
        ]);

        $section4->units()->createMany([
            ['language_code' => 'id', 'title' => 'Unit 1: Perasaan & Emosi', 'description' => 'Mengungkapkan suasana hati dan emosi.', 'order' => 1],
            ['language_code' => 'id', 'title' => 'Unit 2: Cerita Masa Lalu', 'description' => 'Menggunakan bentuk lampau untuk menceritakan kejadian.', 'order' => 2],
            ['language_code' => 'id', 'title' => 'Unit 3: Memberikan Saran', 'description' => 'Berargumen dan memberikan saran kepada orang lain.', 'order' => 3],
        ]);

        // --- BAGIAN 5: LANJUTAN & PROFESIONAL (B2 Upper-Intermediate) ---
        $section5 = Section::create([
            'title' => 'Bagian 5: Profesional & Mahir',
            'description' => 'Kuasai tata bahasa tingkat lanjut untuk dunia kerja dan akademis.',
            'order' => 5,
        ]);

        $section5->units()->createMany([
            ['language_code' => 'id', 'title' => 'Unit 1: Dunia Kerja & Karier', 'description' => 'Percakapan formal di kantor dan wawancara kerja.', 'order' => 1],
            ['language_code' => 'id', 'title' => 'Unit 2: Isu Sosial & Teknologi', 'description' => 'Membahas topik kompleks seputar teknologi dan lingkungan.', 'order' => 2],
            ['language_code' => 'id', 'title' => 'Unit 3: Diplomasi & Negosiasi', 'description' => 'Menguasai frasa kompleks untuk negosiasi tingkat lanjut.', 'order' => 3],
        ]);
    }
}