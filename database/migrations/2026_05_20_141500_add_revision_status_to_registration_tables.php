<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // MySQL / MariaDB: ubah enum agar mendukung nilai revision_requested
            DB::statement("ALTER TABLE student_registrations MODIFY COLUMN status ENUM('pending','approved','rejected','revision_requested') NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE teacher_registrations MODIFY COLUMN status ENUM('pending','approved','rejected','revision_requested') NOT NULL DEFAULT 'pending'");
        }
        // SQLite tidak mendukung ALTER COLUMN, tapi juga tidak membatasi nilai enum di runtime
        // Kolom string biasa di SQLite akan menerima nilai apapun, jadi tidak perlu diubah
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE student_registrations MODIFY COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
            DB::statement("ALTER TABLE teacher_registrations MODIFY COLUMN status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending'");
        }
    }
};
