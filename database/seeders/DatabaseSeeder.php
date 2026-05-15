<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            JurusanSeeder::class,
            SubjectSeeder::class,
            JurusanDetailSeeder::class,
            AdminSeeder::class,
            GuruAccountSeeder::class,
            TeacherStructureSeeder::class,
            SchoolClassStudentSeeder::class,
            TeachingScheduleSeeder::class,
            PublicContentSeeder::class,
        ]);
    }
}
