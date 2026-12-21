<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\FinalGrade;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiswaApiController extends Controller
{
    public function jadwal(Request $request, Student $student): JsonResponse
    {
        $this->authorizeStudentAccess($request, $student, allowTeacher: true);

        $jadwal = Schedule::query()
            ->whereHas('teacherSubjectClass', fn ($q) => $q->where('school_class_id', $student->school_class_id))
            ->orderBy('hari_ke')
            ->get();

        return response()->json($jadwal);
    }

    public function nilai(Request $request, Student $student): JsonResponse
    {
        $this->authorizeStudentAccess($request, $student, allowTeacher: true);

        $nilai = FinalGrade::query()->where('student_id', $student->id)->get();

        return response()->json($nilai);
    }

    public function tagihan(Request $request, Student $student): JsonResponse
    {
        $this->authorizeStudentAccess($request, $student, allowTeacher: false);

        $tagihan = Bill::query()->where('student_id', $student->id)->latest()->get();

        return response()->json($tagihan);
    }

    private function authorizeStudentAccess(Request $request, Student $student, bool $allowTeacher): void
    {
        $user = $request->user();
        $role = $user?->role?->slug;

        if ($role === 'administrasi') {
            return;
        }

        if ($user?->student?->id === $student->id) {
            return;
        }

        if ($allowTeacher && $role === 'guru' && $user?->teacher) {
            $teacherId = $user->teacher->id;
            $teachesClass = TeacherSubjectClass::query()
                ->where('teacher_id', $teacherId)
                ->where('school_class_id', $student->school_class_id)
                ->exists();

            $isHomeroom = $student->schoolClass?->wali_kelas_id === $teacherId;

            if ($teachesClass || $isHomeroom) {
                return;
            }
        }

        abort(403, 'Anda tidak memiliki izin mengakses data siswa ini.');
    }
}
