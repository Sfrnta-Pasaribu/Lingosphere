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
        Schema::create('learning_styles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Contoh: Formal, Kasual, Slang
            $table->string('slug')->unique(); // Contoh: formal, casual, slang
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('learning_styles');
    }
};
