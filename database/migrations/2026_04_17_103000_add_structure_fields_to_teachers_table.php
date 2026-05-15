<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('jabatan_struktural', 100)->nullable()->after('keahlian_jurusan');
            $table->unsignedSmallInteger('urutan_struktur')->default(999)->after('jabatan_struktural');
            $table->boolean('is_kepala_jurusan')->default(false)->after('urutan_struktur');
            $table->index(['is_kepala_jurusan', 'jurusan_id'], 'teachers_kepala_jurusan_idx');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropIndex('teachers_kepala_jurusan_idx');
            $table->dropColumn(['jabatan_struktural', 'urutan_struktur', 'is_kepala_jurusan']);
        });
    }
};
