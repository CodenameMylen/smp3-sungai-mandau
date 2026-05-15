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
        Schema::create('jurusan_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('jurusan_id')->unique()->constrained('jurusans')->cascadeOnDelete();
            $table->text('deskripsi_singkat');
            $table->json('program_pembelajaran');
            $table->json('tempat_magang');
            $table->json('prospek_karier');
            $table->json('sertifikasi_kompetensi')->nullable();
            $table->json('fasilitas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jurusan_details');
    }
};
