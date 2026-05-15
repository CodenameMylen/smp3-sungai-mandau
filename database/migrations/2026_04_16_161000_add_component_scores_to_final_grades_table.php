<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('final_grades', function (Blueprint $table) {
            $table->decimal('tugas_1', 5, 2)->nullable()->after('student_id');
            $table->decimal('tugas_2', 5, 2)->nullable()->after('tugas_1');
            $table->decimal('tugas_3', 5, 2)->nullable()->after('tugas_2');
            $table->decimal('tugas_4', 5, 2)->nullable()->after('tugas_3');
            $table->decimal('uts', 5, 2)->nullable()->after('tugas_4');
            $table->decimal('uas', 5, 2)->nullable()->after('uts');
        });
    }

    public function down(): void
    {
        Schema::table('final_grades', function (Blueprint $table) {
            $table->dropColumn(['tugas_1', 'tugas_2', 'tugas_3', 'tugas_4', 'uts', 'uas']);
        });
    }
};
