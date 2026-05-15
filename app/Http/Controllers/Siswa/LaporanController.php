<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\FinalGrade;
use App\Models\StudentAchievement;
use App\Models\TaskSubmission;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()->student;
        $studentId = $student?->id;

        $nilaiItems = FinalGrade::query()
            ->select('final_grades.nilai_akhir', 'subjects.nama as nama_mapel')
            ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'final_grades.teacher_subject_class_id')
            ->join('subjects', 'subjects.id', '=', 'teacher_subject_classes.subject_id')
            ->where('final_grades.student_id', $studentId)
            ->orderByDesc('final_grades.nilai_akhir')
            ->get();

        $rataNilai = round((float) $nilaiItems->avg('nilai_akhir'), 2);
        $nilaiTertinggi = $nilaiItems->first();
        $nilaiTerendah = $nilaiItems->last();

        $attendanceCounts = Attendance::query()
            ->selectRaw('status, COUNT(*) as total')
            ->where('student_id', $studentId)
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalAbsensi = (int) $attendanceCounts->sum();
        $persentaseHadir = $totalAbsensi > 0
            ? round((((int) ($attendanceCounts['hadir'] ?? 0)) / $totalAbsensi) * 100, 2)
            : 0;

        $taskBaseQuery = TaskSubmission::query()->where('student_id', $studentId);
        $totalTugas = (int) (clone $taskBaseQuery)->count();
        $tugasDinilai = (int) (clone $taskBaseQuery)->whereNotNull('nilai')->count();
        $rataNilaiTugas = round((float) (clone $taskBaseQuery)->whereNotNull('nilai')->avg('nilai'), 2);

        $achievementBaseQuery = StudentAchievement::query()->where('student_id', $studentId);
        $achievementByTingkat = (clone $achievementBaseQuery)
            ->selectRaw('tingkat, COUNT(*) as total')
            ->groupBy('tingkat')
            ->pluck('total', 'tingkat');
        $prestasiItems = (clone $achievementBaseQuery)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return view('siswa.laporan.index', [
            'items' => (clone $achievementBaseQuery)->latest()->paginate(10),
            'prestasiItems' => $prestasiItems,
            'prestasiTerbaru' => $prestasiItems->take(3),
            'academicSummary' => [
                'rata_nilai' => $rataNilai,
                'nilai_tertinggi' => $nilaiTertinggi,
                'nilai_terendah' => $nilaiTerendah,
                'jumlah_mapel' => $nilaiItems->count(),
            ],
            'attendanceSummary' => [
                'total_absensi' => $totalAbsensi,
                'persentase_hadir' => $persentaseHadir,
                'hadir' => (int) ($attendanceCounts['hadir'] ?? 0),
                'izin' => (int) ($attendanceCounts['izin'] ?? 0),
                'sakit' => (int) ($attendanceCounts['sakit'] ?? 0),
                'alfa' => (int) ($attendanceCounts['alfa'] ?? 0),
            ],
            'taskSummary' => [
                'total_tugas' => $totalTugas,
                'tugas_dinilai' => $tugasDinilai,
                'tugas_belum_dinilai' => max($totalTugas - $tugasDinilai, 0),
                'rata_nilai_tugas' => $rataNilaiTugas,
            ],
            'achievementSummary' => [
                'total' => (int) (clone $achievementBaseQuery)->count(),
                'sekolah' => (int) ($achievementByTingkat['sekolah'] ?? 0),
                'kota' => (int) ($achievementByTingkat['kota'] ?? 0),
                'provinsi' => (int) ($achievementByTingkat['provinsi'] ?? 0),
                'nasional' => (int) ($achievementByTingkat['nasional'] ?? 0),
            ],
        ]);
    }
}
