<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherStructureSeeder extends Seeder
{
    public function run(): void
    {
        $teachers = Teacher::query()
            ->with('jurusan')
            ->orderBy('id')
            ->get();

        if ($teachers->isEmpty()) {
            return;
        }

        foreach ($teachers as $teacher) {
            $teacher->update([
                'jabatan_struktural' => 'Guru Mata Pelajaran',
                'urutan_struktur' => 900,
                'is_kepala_jurusan' => false,
            ]);
        }

        $jabatanInti = [
            0 => ['jabatan' => 'Kepala Sekolah', 'urutan' => 1],
            1 => ['jabatan' => 'Wakil Kepala Sekolah Bidang Kurikulum', 'urutan' => 2],
            2 => ['jabatan' => 'Wakil Kepala Sekolah Bidang Kesiswaan', 'urutan' => 3],
            3 => ['jabatan' => 'Wakil Kepala Sekolah Bidang Humas', 'urutan' => 4],
            4 => ['jabatan' => 'Wakil Kepala Sekolah Bidang Sarana Prasarana', 'urutan' => 5],
        ];

        foreach ($jabatanInti as $index => $item) {
            $teacher = $teachers[$index] ?? null;
            if (! $teacher) {
                continue;
            }

            $teacher->update([
                'jabatan_struktural' => $item['jabatan'],
                'urutan_struktur' => $item['urutan'],
                'is_kepala_jurusan' => false,
            ]);
        }

        $groupedByJurusan = $teachers
            ->filter(fn (Teacher $teacher): bool => (int) $teacher->jurusan_id > 0)
            ->groupBy('jurusan_id');

        foreach ($groupedByJurusan as $jurusanTeachers) {
            $kepalaJurusan = $jurusanTeachers->sortBy('id')->first();
            if (! $kepalaJurusan) {
                continue;
            }

            $kodeJurusan = (int) ($kepalaJurusan->jurusan?->kode ?? 0);
            $namaJurusan = $kepalaJurusan->jurusan?->nama ?? 'Jurusan';

            $kepalaJurusan->update([
                'jabatan_struktural' => 'Kepala Jurusan '.$namaJurusan,
                'urutan_struktur' => 20 + ($kodeJurusan > 0 ? $kodeJurusan : 0),
                'is_kepala_jurusan' => true,
            ]);
        }
    }
}
