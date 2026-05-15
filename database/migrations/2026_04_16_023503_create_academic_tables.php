<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_subject_class_id')->constrained('teacher_subject_classes')->cascadeOnDelete();
            $table->unsignedTinyInteger('hari_ke');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan')->nullable();
            $table->timestamps();
        });

        Schema::create('meetings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->unsignedSmallInteger('pertemuan_ke');
            $table->string('topik');
            $table->text('catatan')->nullable();
            $table->dateTime('tanggal_mulai');
            $table->dateTime('tanggal_selesai')->nullable();
            $table->timestamps();
        });

        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->nullable()->constrained('meetings')->nullOnDelete();
            $table->foreignId('teacher_subject_class_id')->constrained('teacher_subject_classes')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi');
            $table->dateTime('deadline');
            $table->decimal('bobot_nilai', 5, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('task_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('file_tugas');
            $table->dateTime('submitted_at');
            $table->enum('status_pengumpulan', ['tepat_waktu', 'terlambat'])->default('tepat_waktu');
            $table->decimal('nilai', 5, 2)->nullable();
            $table->text('catatan_guru')->nullable();
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();
            $table->unique(['task_id', 'student_id']);
        });

        Schema::create('final_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_subject_class_id')->constrained('teacher_subject_classes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->decimal('nilai_akhir', 5, 2);
            $table->string('akreditasi', 5);
            $table->timestamps();
            $table->unique(['teacher_subject_class_id', 'student_id']);
        });

        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meeting_id')->nullable()->constrained('meetings')->nullOnDelete();
            $table->foreignId('teacher_subject_class_id')->constrained('teacher_subject_classes')->cascadeOnDelete();
            $table->dateTime('dibuka_pada');
            $table->dateTime('ditutup_pada')->nullable();
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_session_id')->constrained('attendance_sessions')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alfa']);
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->unique(['attendance_session_id', 'student_id']);
        });

        Schema::create('student_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->string('bidang');
            $table->string('judul');
            $table->text('deskripsi');
            $table->enum('tingkat', ['sekolah', 'kota', 'provinsi', 'nasional']);
            $table->date('tanggal')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_achievements');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('attendance_sessions');
        Schema::dropIfExists('final_grades');
        Schema::dropIfExists('task_submissions');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('meetings');
        Schema::dropIfExists('schedules');
    }
};
