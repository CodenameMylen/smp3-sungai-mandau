<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = auth()->user()->teacher;
        $q = trim((string) $request->query('q', ''));

        // Get class ids from taught subjects
        $taughtClassIds = DB::table('teacher_subject_classes')
            ->where('teacher_id', $teacher?->id)
            ->pluck('school_class_id')
            ->toArray();

        // Get class ids where teacher is wali kelas
        $waliClassIds = DB::table('school_classes')
            ->where('wali_kelas_id', $teacher?->id)
            ->pluck('id')
            ->toArray();

        $mergedIds = array_unique(array_merge($taughtClassIds, $waliClassIds));
        $classIds = collect($mergedIds)->sort()->values();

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
            $selectedClassId = 0;
        }

        $totalKelas = $classIds->count();
        $selectedClass = null;
        $items = null;
        $totalSiswa = 0;

        if ($selectedClassId > 0) {
            $selectedClass = \App\Models\SchoolClass::find($selectedClassId);
            if ($selectedClass) {
                $selectedClass->kelas_label = $this->normalizeClassName((string) $selectedClass->nama);

                $baseQuery = Student::query()
                    ->whereHas('user')
                    ->where('school_class_id', $selectedClassId)
                    ->with('user', 'jurusan', 'schoolClass');

                $totalSiswa = (clone $baseQuery)->count();

                $itemsQuery = (clone $baseQuery);

                if ($q !== '') {
                    $itemsQuery->where(function ($query) use ($q): void {
                        $query
                            ->where('nis', 'like', '%'.$q.'%')
                            ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$q.'%'));
                    });
                }

                $items = $itemsQuery
                    ->select('students.*')
                    ->leftJoin('users', 'users.id', '=', 'students.user_id')
                    ->orderBy('users.name')
                    ->paginate(15)
                    ->withQueryString();

                $items->getCollection()->transform(function (Student $student) {
                    if ($student->schoolClass) {
                        $student->schoolClass->kelas_label = $this->normalizeClassName((string) $student->schoolClass->nama);
                    }

                    return $student;
                });
            }
        }

        return view('guru.siswa.index', [
            'items' => $items,
            'totalSiswa' => $totalSiswa,
            'totalKelas' => $totalKelas,
            'classOptions' => $classOptions,
            'selectedClassId' => $selectedClassId,
            'selectedClass' => $selectedClass,
            'q' => $q,
        ]);
    }

    public function show(Student $student): View
    {
        $teacher = auth()->user()->teacher;
        $isOwnedStudent = Student::query()
            ->where('id', $student->id)
            ->whereIn('school_class_id', function ($query) use ($teacher) {
                $query->select('school_class_id')
                    ->from('teacher_subject_classes')
                    ->where('teacher_id', $teacher?->id);
            })
            ->exists();

        abort_unless($isOwnedStudent, 403);

        $student->load('user', 'jurusan', 'schoolClass', 'subJurusan');
        if ($student->schoolClass) {
            $student->schoolClass->kelas_label = $this->normalizeClassName((string) $student->schoolClass->nama);
        }

        return view('guru.siswa.show', ['student' => $student]);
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
}
