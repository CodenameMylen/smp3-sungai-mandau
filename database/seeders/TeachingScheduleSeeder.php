<?php

namespace Database\Seeders;

use App\Models\TeacherSubjectClass;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeachingScheduleSeeder extends Seeder
{
    private const HARI_AKTIF = [1, 2, 3, 4, 5];

    private const SLOT_JAM = [
        ['07:15:00', '08:45:00'],
        ['09:00:00', '10:30:00'],
        ['10:45:00', '12:15:00'],
        ['13:00:00', '14:30:00'],
        ['14:45:00', '16:15:00'],
    ];

    public function run(): void
    {
        $tahunAjaran = DB::table('school_classes')->value('tahun_ajaran') ?? $this->resolveTahunAjaran();
        $semesterAktif = DB::table('school_classes')->value('semester') ?? 'ganjil';
        $tahunAjaranSebelumnya = $this->previousAcademicYear($tahunAjaran);

        $terms = [
            ['semester' => 'ganjil', 'tahun_ajaran' => $tahunAjaranSebelumnya, 'status' => 'arsip'],
            ['semester' => 'genap', 'tahun_ajaran' => $tahunAjaranSebelumnya, 'status' => 'arsip'],
            ['semester' => $semesterAktif, 'tahun_ajaran' => $tahunAjaran, 'status' => 'aktif'],
        ];

        $mapelUmum = DB::table('subjects')
            ->whereNull('jurusan_id')
            ->orderBy('id')
            ->limit(3)
            ->pluck('id')
            ->values();

        $kelasList = DB::table('school_classes')
            ->select('id', 'nama', 'jurusan_id')
            ->orderBy('id')
            ->get();

        foreach ($kelasList as $kelas) {
            $guruIds = DB::table('teachers')
                ->where('jurusan_id', $kelas->jurusan_id)
                ->orderBy('id')
                ->pluck('id')
                ->values();

            if ($guruIds->isEmpty()) {
                continue;
            }

            $mapelJurusan = DB::table('subjects')
                ->where('jurusan_id', $kelas->jurusan_id)
                ->orderBy('id')
                ->limit(5)
                ->pluck('id')
                ->values();

            $subjectIds = $mapelUmum
                ->concat($mapelJurusan)
                ->unique()
                ->values();

            foreach ($terms as $termIndex => $term) {
                foreach ($subjectIds as $index => $subjectId) {
                    $teacherId = $guruIds[$index % $guruIds->count()];
                    $hariKe = self::HARI_AKTIF[($index + $termIndex + ($kelas->id % count(self::HARI_AKTIF))) % count(self::HARI_AKTIF)];
                    $slot = self::SLOT_JAM[$index % count(self::SLOT_JAM)];
                    $ruangan = 'Ruang '.$this->kodeRuangan($kelas->nama, $index + 1);

                    $teacherSubjectClass = TeacherSubjectClass::query()->updateOrCreate(
                        [
                            'subject_id' => $subjectId,
                            'school_class_id' => $kelas->id,
                            'semester' => $term['semester'],
                            'tahun_ajaran' => $term['tahun_ajaran'],
                        ],
                        [
                            'teacher_id' => $teacherId,
                        ]
                    );

                    DB::table('schedules')->updateOrInsert(
                        ['teacher_subject_class_id' => $teacherSubjectClass->id],
                        [
                            'hari_ke' => $hariKe,
                            'jam_mulai' => $slot[0],
                            'jam_selesai' => $slot[1],
                            'ruangan' => $ruangan,
                            'updated_at' => now(),
                            'created_at' => now(),
                        ]
                    );

                    if ($index < 2) {
                        $deadline = $term['status'] === 'aktif'
                            ? now()->addDays(7 + $index)
                            : now()->subDays(120 + ($termIndex * 7) + $index);

                        DB::table('tasks')->updateOrInsert(
                            [
                                'teacher_subject_class_id' => $teacherSubjectClass->id,
                                'judul' => 'Tugas '.$this->labelMapel($index + 1).' '.$kelas->nama,
                            ],
                            [
                                'meeting_id' => null,
                                'deskripsi' => 'Kerjakan latihan materi dan kumpulkan sebelum batas waktu yang ditentukan.',
                                'deadline' => $deadline,
                                'bobot_nilai' => 20 + ($index * 10),
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]
                        );
                    }
                }
            }
        }
    }

    private function resolveTahunAjaran(): string
    {
        $tahun = (int) now()->format('Y');
        $bulan = (int) now()->format('n');
        $mulai = $bulan >= 7 ? $tahun : $tahun - 1;

        return $mulai.'/'.($mulai + 1);
    }

    private function kodeRuangan(string $namaKelas, int $urutan): string
    {
        $namaKelas = preg_replace('/\s+/', '-', strtoupper($namaKelas)) ?? 'KELAS';

        return $namaKelas.'-'.str_pad((string) $urutan, 2, '0', STR_PAD_LEFT);
    }

    private function labelMapel(int $urutan): string
    {
        return match ($urutan) {
            1 => 'A',
            2 => 'B',
            default => (string) $urutan,
        };
    }

    private function previousAcademicYear(string $tahunAjaran): string
    {
        if (! str_contains($tahunAjaran, '/')) {
            $awal = (int) now()->format('Y') - 1;

            return $awal.'/'.($awal + 1);
        }

        [$mulai, $selesai] = array_map('intval', explode('/', $tahunAjaran));

        return ($mulai - 1).'/'.($selesai - 1);
    }
}
