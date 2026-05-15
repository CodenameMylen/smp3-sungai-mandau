<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\ClassOfficer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StrukturKelasController extends Controller
{
    private const ROLE_LABELS = [
        'ketua_kelas' => 'Ketua Kelas',
        'wakil_ketua' => 'Wakil Ketua',
        'sekretaris' => 'Sekretaris',
        'bendahara' => 'Bendahara',
        'anggota' => 'Anggota',
    ];

    private const SINGLE_ROLES = ['ketua_kelas', 'wakil_ketua', 'sekretaris', 'bendahara'];

    public function index(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $classIds = $this->manageableClassIds($teacher?->id);

        $classOptions = DB::table('school_classes')
            ->whereIn('id', $classIds)
            ->orderByDesc('tingkat')
            ->orderBy('nama')
            ->get(['id', 'nama', 'semester', 'tahun_ajaran'])
            ->map(function ($class) {
                $class->kelas_label = $this->normalizeClassName((string) $class->nama);

                return $class;
            })
            ->values();

        $selectedClassId = (int) $request->query('kelas_id', 0);
        if (! $classIds->contains($selectedClassId)) {
            $selectedClassId = (int) ($classOptions->first()->id ?? 0);
        }

        $students = collect();
        $officers = collect();

        if ($selectedClassId > 0) {
            $students = DB::table('class_students')
                ->join('students', 'students.id', '=', 'class_students.student_id')
                ->join('users', 'users.id', '=', 'students.user_id')
                ->where('class_students.school_class_id', $selectedClassId)
                ->orderBy('users.name')
                ->get([
                    'students.id as student_id',
                    'students.nis',
                    'users.name as nama_siswa',
                ]);

            $this->ensureDefaultAnggota($selectedClassId, (int) $request->user()->id);

            $officers = ClassOfficer::query()
                ->with(['student.user'])
                ->where('school_class_id', $selectedClassId)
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

        $roleHolders = collect(self::SINGLE_ROLES)
            ->mapWithKeys(fn (string $role): array => [$role => $officers->firstWhere('jabatan', $role)]);

        $anggota = $officers
            ->where('jabatan', 'anggota')
            ->values();

        $studentRoleMap = $officers
            ->mapWithKeys(fn (ClassOfficer $officer): array => [$officer->student_id => $officer->jabatan]);

        return view('guru.struktur-kelas.index', [
            'classOptions' => $classOptions,
            'selectedClassId' => $selectedClassId,
            'students' => $students,
            'roleLabels' => self::ROLE_LABELS,
            'roleHolders' => $roleHolders,
            'anggota' => $anggota,
            'studentRoleMap' => $studentRoleMap,
        ]);
    }

    public function assign(Request $request): RedirectResponse
    {
        $teacher = $request->user()->teacher;

        $data = $request->validate([
            'school_class_id' => ['required', 'integer', 'exists:school_classes,id'],
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'jabatan' => ['required', 'in:ketua_kelas,wakil_ketua,sekretaris,bendahara,anggota'],
        ]);

        $classIds = $this->manageableClassIds($teacher?->id);
        if (! $classIds->contains((int) $data['school_class_id'])) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengatur struktur kelas ini.');
        }

        $studentBelongsToClass = DB::table('class_students')
            ->where('school_class_id', (int) $data['school_class_id'])
            ->where('student_id', (int) $data['student_id'])
            ->exists();

        if (! $studentBelongsToClass) {
            return back()->with('error', 'Siswa tidak terdaftar pada kelas terpilih.');
        }

        ClassOfficer::query()
            ->where('school_class_id', (int) $data['school_class_id'])
            ->where('student_id', (int) $data['student_id'])
            ->where('is_active', true)
            ->update([
                'is_active' => false,
                'tanggal_selesai' => now()->toDateString(),
            ]);

        if (in_array($data['jabatan'], self::SINGLE_ROLES, true)) {
            ClassOfficer::query()
                ->where('school_class_id', (int) $data['school_class_id'])
                ->where('jabatan', $data['jabatan'])
                ->where('is_active', true)
                ->update([
                    'is_active' => false,
                    'tanggal_selesai' => now()->toDateString(),
                ]);
        }

        ClassOfficer::query()->create([
            'school_class_id' => (int) $data['school_class_id'],
            'student_id' => (int) $data['student_id'],
            'jabatan' => $data['jabatan'],
            'tanggal_mulai' => now()->toDateString(),
            'is_active' => true,
            'assigned_by' => $request->user()->id,
        ]);

        return redirect()
            ->route('guru.struktur-kelas.index', ['kelas_id' => (int) $data['school_class_id']])
            ->with('success', 'Jabatan siswa berhasil diperbarui.');
    }

    public function dismiss(Request $request, ClassOfficer $classOfficer): RedirectResponse
    {
        $teacher = $request->user()->teacher;
        $classIds = $this->manageableClassIds($teacher?->id);

        if (! $classIds->contains((int) $classOfficer->school_class_id)) {
            return back()->with('error', 'Anda tidak memiliki akses untuk memberhentikan jabatan ini.');
        }

        if (! $classOfficer->is_active) {
            return back()->with('error', 'Jabatan ini sudah tidak aktif.');
        }

        $classOfficer->update([
            'is_active' => false,
            'tanggal_selesai' => now()->toDateString(),
        ]);

        return redirect()
            ->route('guru.struktur-kelas.index', ['kelas_id' => $classOfficer->school_class_id])
            ->with('success', 'Siswa berhasil diberhentikan dari jabatan.');
    }

    private function manageableClassIds(?int $teacherId)
    {
        if (! $teacherId) {
            return collect();
        }

        $waliClassIds = DB::table('school_classes')
            ->where('wali_kelas_id', $teacherId)
            ->pluck('id');

        $teachingClassIds = DB::table('teacher_subject_classes')
            ->where('teacher_id', $teacherId)
            ->pluck('school_class_id');

        return $waliClassIds
            ->merge($teachingClassIds)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->sort()
            ->values();
    }

    private function normalizeClassName(?string $className): string
    {
        if (! $className) {
            return '-';
        }

        if (preg_match('/\s([A-Z])$/', $className, $match) !== 1) {
            return $className;
        }

        $suffix = $match[1];
        $number = (ord($suffix) - ord('A')) + 1;

        if ($number < 1 || $number > 26) {
            return $className;
        }

        return preg_replace('/\s[A-Z]$/', ' '.$number, $className) ?? $className;
    }

    private function ensureDefaultAnggota(int $classId, ?int $assignedBy = null): void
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
            ->map(function (int $studentId) use ($classId, $assignedBy, $now, $today): array {
                return [
                    'school_class_id' => $classId,
                    'student_id' => $studentId,
                    'jabatan' => 'anggota',
                    'tanggal_mulai' => $today,
                    'is_active' => true,
                    'assigned_by' => $assignedBy,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })
            ->all();

        DB::table('class_officers')->insert($rows);
    }
}
