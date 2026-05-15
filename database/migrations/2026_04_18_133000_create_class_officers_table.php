<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_officers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained('school_classes')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->enum('jabatan', ['ketua_kelas', 'wakil_ketua', 'sekretaris', 'bendahara', 'anggota']);
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['school_class_id', 'is_active'], 'class_officers_class_active_idx');
            $table->index(['student_id', 'is_active'], 'class_officers_student_active_idx');
            $table->index(['school_class_id', 'jabatan', 'is_active'], 'class_officers_role_active_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_officers');
    }
};

