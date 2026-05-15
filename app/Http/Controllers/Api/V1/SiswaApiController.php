<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\FinalGrade;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class SiswaApiController extends Controller
{
    public function jadwal(Student $student): JsonResponse
    {
        $jadwal = Schedule::query()
            ->whereHas('teacherSubjectClass', fn ($q) => $q->where('school_class_id', $student->school_class_id))
            ->orderBy('hari_ke')
            ->get();

        return response()->json($jadwal);
    }

    public function nilai(Student $student): JsonResponse
    {
        $nilai = FinalGrade::query()->where('student_id', $student->id)->get();

        return response()->json($nilai);
    }

    public function tagihan(Student $student): JsonResponse
    {
        $tagihan = Bill::query()->where('student_id', $student->id)->latest()->get();

        return response()->json($tagihan);
    }
}
