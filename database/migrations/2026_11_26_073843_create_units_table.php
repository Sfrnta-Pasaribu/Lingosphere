<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_id')->nullable(); // Definisikan kolom dulu
            $table->string('language_code', 10); 
            $table->string('title'); 
            $table->text('description')->nullable();
            $table->integer('order')->default(1); 
            $table->timestamps();
            // Hubungkan foreign key secara terpisah agar tidak error sintaks
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};