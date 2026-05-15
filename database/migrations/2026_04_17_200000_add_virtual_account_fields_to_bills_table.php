<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->string('va_bank', 20)->nullable()->after('jatuh_tempo');
            $table->string('va_number', 40)->nullable()->index()->after('va_bank');
            $table->dateTime('va_generated_at')->nullable()->after('va_number');
            $table->dateTime('va_expired_at')->nullable()->after('va_generated_at');
            $table->enum('va_status', ['belum_dibuat', 'aktif', 'dibayar', 'kedaluwarsa'])->default('belum_dibuat')->after('va_expired_at');
        });
    }

    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['va_bank', 'va_number', 'va_generated_at', 'va_expired_at', 'va_status']);
        });
    }
};
