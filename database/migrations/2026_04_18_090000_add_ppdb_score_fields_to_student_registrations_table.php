<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->decimal('nilai_bahasa_indonesia', 5, 2)->nullable()->after('sub_jurusan_id');
            $table->decimal('nilai_matematika', 5, 2)->nullable()->after('nilai_bahasa_indonesia');
            $table->decimal('nilai_ipa', 5, 2)->nullable()->after('nilai_matematika');
            $table->decimal('nilai_bahasa_inggris', 5, 2)->nullable()->after('nilai_ipa');
            $table->decimal('nilai_rata_rata', 5, 2)->default(0)->after('nilai_bahasa_inggris');

            $table->index(['jurusan_id', 'nilai_rata_rata'], 'student_reg_jurusan_nilai_idx');
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropIndex('student_reg_jurusan_nilai_idx');
            $table->dropColumn([
                'nilai_bahasa_indonesia',
                'nilai_matematika',
                'nilai_ipa',
                'nilai_bahasa_inggris',
                'nilai_rata_rata',
            ]);
        });
    }
};
