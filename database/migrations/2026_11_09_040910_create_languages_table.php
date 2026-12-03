<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('languages', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // Contoh: English, Bahasa Indonesia
            $table->string('code')->unique();            // Contoh: en, id, es
            $table->string('flag_url');                  // Link API bendera (Contoh: https://flagcdn.com/w80/us.png)
            $table->boolean('is_active')->default(true); // Status aktif bahasa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('languages');
    }
};