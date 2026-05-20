<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->string('assigned_nisn')->nullable()->after('status');
            $table->string('assigned_nomor_induk')->nullable()->after('assigned_nisn');
            $table->string('assigned_password_hint')->nullable()->after('assigned_nomor_induk');
        });
    }

    public function down(): void
    {
        Schema::table('student_registrations', function (Blueprint $table) {
            $table->dropColumn(['assigned_nisn', 'assigned_nomor_induk', 'assigned_password_hint']);
        });
    }
};
