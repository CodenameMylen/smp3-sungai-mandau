<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\ClassOfficer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StrukturSiswaController extends Controller
{
    private const ROLE_LABELS = [
        'ketua_kelas' => 'Ketua Kelas',
        'wakil_ketua' => 'Wakil Ketua',
        'sekretaris' => 'Sekretaris',
        'bendahara' => 'Bendahara',
    ];

    public function index(Request $request): View
    {
        $student = $request->user()->student?->load('schoolClass.waliKelas.user');
        $classId = $student?->school_class_id;

        $officers = collect();
        if ($classId) {
            $this->ensureDefaultAnggota((int) $classId);

            $officers = ClassOfficer::query()
                ->with(['student.user'])
                ->where('school_class_id', $classId)
                ->where('is_active', true)
                ->get()
                ->sortBy(function (ClassOfficer $officer) {
                    $positionOrder = match ($officer->jabatan) {
                        'ketua_kelas' => 1,
                        'wakil_ketua' => 2,
                        'sekretaris' => 3,
                        'bendahara' => 4,
                        default => 5,
                    };

                    return $positionOrder.'-'.mb_strtolower((string) $officer->student?->user?->name);
                })
                ->values();
        }

        $roleHolders = collect(self::ROLE_LABELS)
            ->mapWithKeys(fn (string $label, string $key): array => [$key => $officers->firstWhere('jabatan', $key)]);

        $anggota = $officers
            ->where('jabatan', 'anggota')
            ->values();

        return view('siswa.struktur-siswa.index', [
            'className' => $student?->schoolClass?->nama,
            'waliKelasName' => $student?->schoolClass?->waliKelas?->user?->name ?? 'Belum ditunjuk',
            'roleLabels' => self::ROLE_LABELS,
            'roleHolders' => $roleHolders,
            'anggota' => $anggota,
        ]);
    }

    private function ensureDefaultAnggota(int $classId): void
    {
        $studentIds = DB::table('class_students')
            ->where('school_class_id', $classId)
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id)
            ->values();

        if ($studentIds->isEmpty()) {
            return;
        }

        $activeOfficerStudentIds = ClassOfficer::query()
            ->where('school_class_id', $classId)
            ->where('is_active', true)
            ->pluck('student_id')
            ->map(fn ($id) => (int) $id)
            ->values();

        $missingStudentIds = $studentIds->diff($activeOfficerStudentIds)->values();
        if ($missingStudentIds->isEmpty()) {
            return;
        }

        $now = now();
        $today = $now->toDateString();

        $rows = $missingStudentIds
            ->map(function (int $studentId) use ($classId, $now, $today): array {
                return [
                    'school_class_id' => $classId,
                    'student_id' => $studentId,
                    'jabatan' => 'anggota',
                    'tanggal_mulai' => $today,
                    'is_active' => true,
                    'assigned_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })
            ->all();

        DB::table('class_officers')->insert($rows);
    }
}
