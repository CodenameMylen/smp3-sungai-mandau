<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teacher_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('email')->index();
            $table->string('no_hp', 30);
            $table->string('keahlian_jurusan');
            $table->string('nip', 50)->nullable();
            $table->text('alamat');
            $table->string('file_ktp');
            $table->string('file_ijazah');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('student_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('email')->index();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('no_hp_siswa', 30);
            $table->string('no_hp_orang_tua', 30);
            $table->unsignedBigInteger('jurusan_id')->nullable();
            $table->unsignedBigInteger('sub_jurusan_id')->nullable();
            $table->string('foto');
            $table->string('file_kk');
            $table->string('file_ijazah_smp');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_registrations');
        Schema::dropIfExists('teacher_registrations');
    }
};
