<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use App\Models\Schedule;
use App\Models\Task;
use App\Models\TeacherSubjectClass;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $teacher = auth()->user()->teacher;
        $teacherId = $teacher?->id;
        $todayNumber = now()->dayOfWeekIso;

        $jadwalHariIni = Schedule::query()
            ->select(
                'schedules.jam_mulai',
                'schedules.jam_selesai',
                'schedules.ruangan',
                'subjects.nama as nama_mapel',
                'school_classes.nama as nama_kelas'
            )
            ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'schedules.teacher_subject_class_id')
            ->join('subjects', 'subjects.id', '=', 'teacher_subject_classes.subject_id')
            ->join('school_classes', 'school_classes.id', '=', 'teacher_subject_classes.school_class_id')
            ->where('teacher_subject_classes.teacher_id', $teacherId)
            ->where('schedules.hari_ke', $todayNumber)
            ->orderBy('schedules.jam_mulai')
            ->get();

        return view('guru.dashboard', [
            'jadwalHariIni' => $jadwalHariIni,
            'kelasDiajar' => TeacherSubjectClass::query()->where('teacher_id', $teacherId)->count(),
            'tugasAktif' => Task::query()
                ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'tasks.teacher_subject_class_id')
                ->where('teacher_subject_classes.teacher_id', $teacherId)
                ->where('tasks.deadline', '>=', now())
                ->count(),
            'sesiAbsensiAktif' => AttendanceSession::query()
                ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'attendance_sessions.teacher_subject_class_id')
                ->where('teacher_subject_classes.teacher_id', $teacherId)
                ->where('attendance_sessions.is_open', true)
                ->count(),
        ]);
    }
}
