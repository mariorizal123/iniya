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
        Schema::create('films', function (Blueprint $table) {
            $table->id('id_film');
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->date('tahun')->nullable();
            $table->string('rating')->nullable();
            $table->string('thumbnail')->nullable();
            $table->string('video')->nullable();
            $table->date('created_at')->nullable();
            $table->string('subtitle')->nullable();
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
