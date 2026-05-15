<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homeroom_student_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('wali_kelas_id')->constrained('teachers')->cascadeOnDelete();
            $table->string('semester', 10);
            $table->string('tahun_ajaran', 20);
            $table->decimal('nilai_akhir', 5, 2);
            $table->string('akreditasi', 5);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(
                ['school_class_id', 'student_id', 'semester', 'tahun_ajaran'],
                'homeroom_grade_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homeroom_student_grades');
    }
};
