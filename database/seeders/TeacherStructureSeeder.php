<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherStructureSeeder extends Seeder
{
    public function run(): void
    {
        foreach (GuruAccountSeeder::STRUKTUR_PERSONNEL as $person) {
            $teacher = Teacher::query()->where('nig', $person['nig'])->first();
            if (! $teacher) {
                continue;
            }

            $teacher->update([
                'jabatan_struktural' => $person['jabatan'],
                'urutan_struktur' => $person['urutan'],
                'is_kepala_jurusan' => false,
            ]);
        }
    }
}
