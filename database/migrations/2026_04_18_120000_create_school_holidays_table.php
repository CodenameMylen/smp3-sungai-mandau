<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_holidays', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai')->nullable();
            $table->enum('kategori', ['nasional', 'sekolah'])->default('nasional');
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'tanggal_mulai', 'tanggal_selesai'], 'school_holidays_active_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_holidays');
    }
};

