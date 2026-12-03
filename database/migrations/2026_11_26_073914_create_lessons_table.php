<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained()->onDelete('cascade');
            $table->string('title'); // Contoh: "Perkenalan Diri"
            $table->string('formality_level')->default('standard'); // standard, formal, slang/non-formal
            $table->integer('order')->default(1); // Urutan langkah (node) dalam unit
            $table->json('content_data')->nullable(); // Menyimpan data soal/materi berbentuk JSON
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};