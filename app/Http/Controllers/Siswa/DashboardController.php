<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\BillPayment;
use App\Models\FinalGrade;
use App\Models\Schedule;
use App\Models\TaskSubmission;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()->student;
        $studentId = $student?->id;
        $schoolClassId = $student?->school_class_id;
        $todayNumber = now()->dayOfWeekIso;

        $jadwalHariIni = Schedule::query()
            ->select(
                'schedules.jam_mulai',
                'schedules.jam_selesai',
                'schedules.ruangan',
                'subjects.nama as nama_mapel',
                'users.name as nama_guru'
            )
            ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'schedules.teacher_subject_class_id')
            ->join('subjects', 'subjects.id', '=', 'teacher_subject_classes.subject_id')
            ->join('teachers', 'teachers.id', '=', 'teacher_subject_classes.teacher_id')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->where('teacher_subject_classes.school_class_id', $schoolClassId)
            ->where('schedules.hari_ke', $todayNumber)
            ->orderBy('schedules.jam_mulai')
            ->get();

        $nilaiItems = FinalGrade::query()
            ->select('final_grades.teacher_subject_class_id', 'final_grades.nilai_akhir', 'subjects.nama as nama_mapel')
            ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'final_grades.teacher_subject_class_id')
            ->join('subjects', 'subjects.id', '=', 'teacher_subject_classes.subject_id')
            ->where('final_grades.student_id', $studentId)
            ->orderBy('teacher_subject_classes.semester')
            ->orderBy('subjects.nama')
            ->get();

        $rataKelasByMapel = FinalGrade::query()
            ->selectRaw('teacher_subject_class_id, AVG(nilai_akhir) as rata_kelas')
            ->whereIn('teacher_subject_class_id', $nilaiItems->pluck('teacher_subject_class_id'))
            ->groupBy('teacher_subject_class_id')
            ->pluck('rata_kelas', 'teacher_subject_class_id');

        [$chartLabels, $chartNilaiSiswa, $chartNilaiKelas] = $this->buildNilaiTrendChart($nilaiItems, $rataKelasByMapel);

        $billsBaseQuery = Bill::query()->where('student_id', $studentId);
        $totalTagihan = (float) (clone $billsBaseQuery)->sum('nominal');
        $totalTerbayar = (float) (clone $billsBaseQuery)->sum('total_terbayar');
        $totalSisa = max($totalTagihan - $totalTerbayar, 0);

        $totalTransaksiPembayaran = BillPayment::query()
            ->join('bills', 'bills.id', '=', 'bill_payments.bill_id')
            ->where('bills.student_id', $studentId)
            ->count();

        $totalNominalPembayaran = (float) BillPayment::query()
            ->join('bills', 'bills.id', '=', 'bill_payments.bill_id')
            ->where('bills.student_id', $studentId)
            ->sum('bill_payments.nominal_bayar');

        return view('siswa.dashboard', [
            'jadwalHariIni' => $jadwalHariIni,
            'tugasPending' => TaskSubmission::query()->where('student_id', $studentId)->whereNull('nilai')->count(),
            'tagihanPending' => (clone $billsBaseQuery)->where('status', '!=', 'lunas')->count(),
            'chartLabels' => $chartLabels,
            'chartNilaiSiswa' => $chartNilaiSiswa,
            'chartNilaiKelas' => $chartNilaiKelas,
            'tagihanSummary' => [
                'total' => $totalTagihan,
                'terbayar' => $totalTerbayar,
                'sisa' => $totalSisa,
                'lunas' => (clone $billsBaseQuery)->where('status', 'lunas')->count(),
            ],
            'billTerbaru' => (clone $billsBaseQuery)->latest()->take(5)->get(),
            'pembayaranSummary' => [
                'total_transaksi' => $totalTransaksiPembayaran,
                'total_nominal' => $totalNominalPembayaran,
            ],
        ]);
    }

    private function buildNilaiTrendChart(Collection $nilaiItems, Collection $rataKelasByMapel): array
    {
        $labels = [];
        $nilaiSiswa = [];
        $nilaiKelas = [];

        foreach ($nilaiItems as $index => $nilai) {
            $labels[] = $nilai->nama_mapel.' '.($index + 1);
            $nilaiSiswa[] = (float) $nilai->nilai_akhir;
            $nilaiKelas[] = round((float) ($rataKelasByMapel[$nilai->teacher_subject_class_id] ?? 0), 2);
        }

        return [$labels, $nilaiSiswa, $nilaiKelas];
    }
}
