<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class KelasApiController extends Controller
{
    public function siswa(Request $request, SchoolClass $schoolClass): JsonResponse
    {
        $user = $request->user();
        $role = $user?->role?->slug;

        $isAuthorized = $role === 'administrasi'
            || $role === 'guru'
            || ($user?->student && (int) $user->student->school_class_id === (int) $schoolClass->id);

        if (! $isAuthorized) {
            abort(403, 'Anda tidak memiliki izin mengakses daftar siswa kelas ini.');
        }

        $items = Student::query()
            ->where('school_class_id', $schoolClass->id)
            ->with('user:id,name,nomor_induk,foto_profil')
            ->get(['id', 'user_id', 'school_class_id', 'nis']);

        return response()->json($items);
    }
}
