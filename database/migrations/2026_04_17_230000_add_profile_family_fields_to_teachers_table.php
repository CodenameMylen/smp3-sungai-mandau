<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('tempat_lahir', 100)->nullable()->after('keahlian_jurusan');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->text('alamat_tinggal')->nullable()->after('tanggal_lahir');
            $table->string('nama_ayah', 150)->nullable()->after('alamat_tinggal');
            $table->string('tempat_lahir_ayah', 100)->nullable()->after('nama_ayah');
            $table->date('tanggal_lahir_ayah')->nullable()->after('tempat_lahir_ayah');
            $table->string('pekerjaan_ayah', 100)->nullable()->after('tanggal_lahir_ayah');
            $table->string('nama_ibu', 150)->nullable()->after('pekerjaan_ayah');
            $table->string('tempat_lahir_ibu', 100)->nullable()->after('nama_ibu');
            $table->date('tanggal_lahir_ibu')->nullable()->after('tempat_lahir_ibu');
            $table->string('pekerjaan_ibu', 100)->nullable()->after('tanggal_lahir_ibu');
            $table->string('nama_wali', 150)->nullable()->after('pekerjaan_ibu');
            $table->string('hubungan_wali', 60)->nullable()->after('nama_wali');
            $table->string('no_hp_wali', 30)->nullable()->after('hubungan_wali');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'tanggal_lahir',
                'alamat_tinggal',
                'nama_ayah',
                'tempat_lahir_ayah',
                'tanggal_lahir_ayah',
                'pekerjaan_ayah',
                'nama_ibu',
                'tempat_lahir_ibu',
                'tanggal_lahir_ibu',
                'pekerjaan_ibu',
                'nama_wali',
                'hubungan_wali',
                'no_hp_wali',
            ]);
        });
    }
};
