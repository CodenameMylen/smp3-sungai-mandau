<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class KelasApiController extends Controller
{
    public function siswa(SchoolClass $schoolClass): JsonResponse
    {
        $items = Student::query()->where('school_class_id', $schoolClass->id)->with('user')->get();

        return response()->json($items);
    }
}
