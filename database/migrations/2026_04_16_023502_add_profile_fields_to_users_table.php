<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete()->after('id');
            $table->string('nomor_induk', 30)->nullable()->unique()->after('email');
            $table->string('no_hp', 30)->nullable()->after('nomor_induk');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->string('foto_profil')->nullable()->after('alamat');
            $table->boolean('is_active')->default(true)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('role_id');
            $table->dropColumn(['nomor_induk', 'no_hp', 'alamat', 'foto_profil', 'is_active']);
        });
    }
};
