<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\FinalGrade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WaliKelasNilaiController extends Controller
{
    public function index(Request $request): View
    {
        $teacher = auth()->user()->teacher;
        $q = trim((string) $request->query('q', ''));

        $kelasWali = SchoolClass::query()
            ->where('wali_kelas_id', $teacher?->id)
            ->orderByDesc('tingkat')
            ->orderBy('nama')
            ->get()
            ->map(function (SchoolClass $schoolClass) {
                $schoolClass->kelas_label = $this->normalizeClassName($schoolClass->nama);

                return $schoolClass;
            });

        $selectedClassId = (int) $request->query('kelas_id', 0);
        $selectedClass = $kelasWali->firstWhere('id', $selectedClassId) ?? $kelasWali->first();

        $students = null;
        if ($selectedClass) {
            $studentQuery = DB::table('class_students')
                ->join('students', 'students.id', '=', 'class_students.student_id')
                ->join('users', 'users.id', '=', 'students.user_id')
                ->where('class_students.school_class_id', $selectedClass->id);

            if ($q !== '') {
                $studentQuery->where(function ($nested) use ($q): void {
                    $nested
                        ->where('users.name', 'like', '%'.$q.'%')
                        ->orWhere('students.nis', 'like', '%'.$q.'%');
                });
            }

            $students = $studentQuery
                ->select(
                    'students.id as student_id',
                    'students.nis',
                    'users.name as nama_siswa'
                )
                ->orderBy('users.name')
                ->paginate(20)
                ->withQueryString();
        }

        return view('guru.wali-kelas.nilai', [
            'kelasWali' => $kelasWali,
            'selectedClass' => $selectedClass,
            'students' => $students,
            'q' => $q,
            'isStudentDetail' => false,
        ]);
    }

    public function showStudent(Request $request, Student $student): View
    {
        $teacher = auth()->user()->teacher;
        $schoolClass = SchoolClass::query()->find($student->school_class_id);
        abort_unless($teacher && $schoolClass && $schoolClass->wali_kelas_id === $teacher->id, 403);
        $schoolClass->kelas_label = $this->normalizeClassName($schoolClass->nama);
        $q = trim((string) $request->query('q', ''));

        $subjectRowsQuery = DB::table('teacher_subject_classes')
            ->join('subjects', 'subjects.id', '=', 'teacher_subject_classes.subject_id')
            ->join('teachers', 'teachers.id', '=', 'teacher_subject_classes.teacher_id')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->leftJoin('final_grades as fg', function ($join) use ($student): void {
                $join
                    ->on('fg.teacher_subject_class_id', '=', 'teacher_subject_classes.id')
                    ->where('fg.student_id', '=', $student->id);
            })
            ->where('school_class_id', $schoolClass->id)
            ->where('teacher_subject_classes.semester', $schoolClass->semester)
            ->where('teacher_subject_classes.tahun_ajaran', $schoolClass->tahun_ajaran);

        if ($q !== '') {
            $subjectRowsQuery->where(function ($nested) use ($q): void {
                $nested
                    ->where('subjects.nama', 'like', '%'.$q.'%')
                    ->orWhere('subjects.kode', 'like', '%'.$q.'%')
                    ->orWhere('users.name', 'like', '%'.$q.'%');
            });
        }

        $subjects = $subjectRowsQuery
            ->select(
                'teacher_subject_classes.id as teacher_subject_class_id',
                'subjects.nama as nama_mapel',
                'subjects.kode as kode_mapel',
                'users.name as nama_guru',
                DB::raw('fg.tugas_1 as tugas_1'),
                DB::raw('fg.tugas_2 as tugas_2'),
                DB::raw('fg.tugas_3 as tugas_3'),
                DB::raw('fg.tugas_4 as tugas_4'),
                DB::raw('fg.uts as uts'),
                DB::raw('fg.uas as uas'),
                DB::raw('fg.nilai_akhir as nilai_akhir'),
                DB::raw('fg.akreditasi as akreditasi')
            )
            ->orderBy('subjects.nama')
            ->paginate(20)
            ->withQueryString();

        return view('guru.wali-kelas.nilai', [
            'kelasWali' => collect([$schoolClass]),
            'selectedClass' => $schoolClass,
            'students' => null,
            'selectedStudent' => $student,
            'subjects' => $subjects,
            'q' => $q,
            'isStudentDetail' => true,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $teacher = auth()->user()->teacher;

        $request->validate([
            'teacher_subject_class_id' => ['required', 'exists:teacher_subject_classes,id'],
            'student_id' => ['required', 'exists:students,id'],
            'tugas_1' => ['required', 'numeric', 'min:0', 'max:100'],
            'tugas_2' => ['required', 'numeric', 'min:0', 'max:100'],
            'tugas_3' => ['required', 'numeric', 'min:0', 'max:100'],
            'tugas_4' => ['required', 'numeric', 'min:0', 'max:100'],
            'uts' => ['required', 'numeric', 'min:0', 'max:100'],
            'uas' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $teacherSubjectClass = TeacherSubjectClass::query()
            ->with('schoolClass')
            ->where('id', $request->teacher_subject_class_id)
            ->first();

        $selectedClass = $teacherSubjectClass?->schoolClass;
        if (! $selectedClass || $selectedClass->wali_kelas_id !== $teacher?->id) {
            return back()->with('error', 'Anda tidak memiliki akses ke kelas/mapel ini.');
        }

        $studentExists = DB::table('class_students')
            ->where('school_class_id', $selectedClass->id)
            ->where('student_id', $request->student_id)
            ->exists();

        if (! $studentExists) {
            return back()->with('error', 'Siswa tidak terdaftar pada kelas wali ini.');
        }

        $tugas1 = (float) $request->tugas_1;
        $tugas2 = (float) $request->tugas_2;
        $tugas3 = (float) $request->tugas_3;
        $tugas4 = (float) $request->tugas_4;
        $uts = (float) $request->uts;
        $uas = (float) $request->uas;
        $nilai = round(($tugas1 + $tugas2 + $tugas3 + $tugas4 + $uts + $uas) / 6, 2);

        $akreditasi = match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 85 => 'A-',
            $nilai >= 75 => 'B',
            default => 'C',
        };

        FinalGrade::query()->updateOrCreate(
            [
                'teacher_subject_class_id' => $teacherSubjectClass->id,
                'student_id' => $request->student_id,
            ],
            [
                'tugas_1' => $tugas1,
                'tugas_2' => $tugas2,
                'tugas_3' => $tugas3,
                'tugas_4' => $tugas4,
                'uts' => $uts,
                'uas' => $uas,
                'nilai_akhir' => $nilai,
                'akreditasi' => $akreditasi,
            ]
        );

        return back()->with('success', 'Nilai mapel siswa berhasil disimpan dan nilai akhir diperbarui.');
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
