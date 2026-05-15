<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;

class GuruApiController extends Controller
{
    public function jadwal(Teacher $teacher): JsonResponse
    {
        $jadwal = Schedule::query()
            ->whereHas('teacherSubjectClass', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->orderBy('hari_ke')
            ->get();

        return response()->json($jadwal);
    }
}
