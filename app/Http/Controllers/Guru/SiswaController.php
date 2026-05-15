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

        $classIds = DB::table('teacher_subject_classes')
            ->where('teacher_id', $teacher?->id)
            ->distinct()
            ->orderBy('school_class_id')
            ->pluck('school_class_id')
            ->values();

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

        $baseQuery = Student::query()
            ->whereHas('user')
            ->whereIn('school_class_id', $classIds)
            ->with('user', 'jurusan', 'schoolClass');

        $totalSiswa = (clone $baseQuery)->count();
        $totalKelas = $classIds->count();

        $itemsQuery = (clone $baseQuery);
        if ($selectedClassId > 0) {
            $itemsQuery->where('school_class_id', $selectedClassId);
        }

        if ($q !== '') {
            $itemsQuery->where(function ($query) use ($q): void {
                $query
                    ->where('nis', 'like', '%'.$q.'%')
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', '%'.$q.'%'))
                    ->orWhereHas('schoolClass', fn ($classQuery) => $classQuery->where('nama', 'like', '%'.$q.'%'));
            });
        }

        if ($totalKelas === 0) {
            $items = new LengthAwarePaginator([], 0, 15);
            $items->setPath(route('guru.siswa.index'));
        } else {
            $items = $itemsQuery
                ->select('students.*')
                ->leftJoin('users', 'users.id', '=', 'students.user_id')
                ->orderBy('students.school_class_id')
                ->orderBy('users.name')
                ->paginate(15)
                ->withQueryString();
        }

        $items->getCollection()->transform(function (Student $student) {
            if ($student->schoolClass) {
                $student->schoolClass->kelas_label = $this->normalizeClassName((string) $student->schoolClass->nama);
            }

            return $student;
        });

        return view('guru.siswa.index', [
            'items' => $items,
            'totalSiswa' => $totalSiswa,
            'totalKelas' => $totalKelas,
            'classOptions' => $classOptions,
            'selectedClassId' => $selectedClassId,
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
