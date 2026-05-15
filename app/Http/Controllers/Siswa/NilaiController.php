<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\FinalGrade;
use App\Models\HomeroomStudentGrade;
use Illuminate\View\View;

class NilaiController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()->student;
        $nilaiWaliKelas = HomeroomStudentGrade::query()
            ->where('student_id', $student?->id)
            ->when($student?->school_class_id, function ($query, $schoolClassId): void {
                $query->where('school_class_id', $schoolClassId);
            })
            ->latest()
            ->first();

        return view('siswa.nilai.index', [
            'items' => FinalGrade::query()->where('student_id', $student?->id)->paginate(10),
            'nilaiWaliKelas' => $nilaiWaliKelas,
        ]);
    }
}
