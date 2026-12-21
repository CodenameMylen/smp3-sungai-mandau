<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuruApiController extends Controller
{
    public function jadwal(Request $request, Teacher $teacher): JsonResponse
    {
        $user = $request->user();
        $role = $user?->role?->slug;

        if ($role !== 'administrasi' && $user?->teacher?->id !== $teacher->id) {
            abort(403, 'Anda tidak memiliki izin mengakses jadwal guru ini.');
        }

        $jadwal = Schedule::query()
            ->whereHas('teacherSubjectClass', fn ($q) => $q->where('teacher_id', $teacher->id))
            ->orderBy('hari_ke')
            ->get();

        return response()->json($jadwal);
    }
}
