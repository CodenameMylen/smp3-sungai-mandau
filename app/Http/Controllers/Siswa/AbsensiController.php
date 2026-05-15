<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\SchoolHoliday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiController extends Controller
{
    public function index(): View
    {
        $student = auth()->user()->student;
        $schoolClassId = $student?->school_class_id;
        $kelasSaya = $student?->schoolClass?->nama;
        $studentId = $student?->id;

        $this->autoMarkAlphaForExpiredSessions($schoolClassId, $studentId);

        $sesiKelas = AttendanceSession::query()
            ->with([
                'teacherSubjectClass.subject',
                'teacherSubjectClass.teacher.user',
                'teacherSubjectClass.schoolClass',
                'attendances' => fn ($query) => $query->where('student_id', $studentId),
            ])
            ->where('is_open', true)
            ->whereHas('teacherSubjectClass', fn ($q) => $q->where('school_class_id', $schoolClassId))
            ->orderByDesc('dibuka_pada')
            ->get();

        $sesiTerbuka = $sesiKelas->map(function ($sesi) {
            $attendance = $sesi->attendances->first();
            $holiday = $this->resolveHolidayForSession($sesi);
            $status = $this->resolveSessionStatus($sesi, $attendance, $holiday);
            $canSubmit = $status === 'berlangsung' && ! $attendance;

            $sesi->status_absensi = $status;
            $sesi->bisa_absen = $canSubmit;
            $sesi->attendance_saya = $attendance;
            $sesi->holiday_info = $holiday;

            return $sesi;
        });

        $sesiTerbukaKelasLain = AttendanceSession::query()
            ->where('is_open', true)
            ->whereHas('teacherSubjectClass', fn ($q) => $q->where('school_class_id', '!=', $schoolClassId))
            ->count();

        $mapelSaya = $sesiTerbuka
            ->pluck('teacherSubjectClass.subject')
            ->filter()
            ->unique('id')
            ->values();

        return view('siswa.absensi.index', [
            'riwayat' => Attendance::query()
                ->with(['attendanceSession.teacherSubjectClass.subject', 'attendanceSession.teacherSubjectClass.teacher.user'])
                ->where('student_id', $student?->id)
                ->latest()
                ->paginate(15),
            'sesiTerbuka' => $sesiTerbuka,
            'mapelSaya' => $mapelSaya,
            'kelasSaya' => $kelasSaya,
            'sesiTerbukaKelasLain' => $sesiTerbukaKelasLain,
        ]);
    }

    public function store(Request $request, AttendanceSession $attendanceSession): RedirectResponse
    {
        $student = auth()->user()->student;

        $holiday = $this->resolveHolidayForSession($attendanceSession);
        if ($holiday) {
            return back()->with('error', 'Absensi tidak dibuka karena hari libur "'.$holiday->nama.'".');
        }

        if (! $attendanceSession->is_open) {
            return back()->with('error', 'Sesi absensi sudah ditutup.');
        }

        $attendanceSession->load('teacherSubjectClass');
        if (($attendanceSession->teacherSubjectClass?->school_class_id ?? null) !== $student?->school_class_id) {
            return back()->with('error', 'Sesi absensi ini tidak sesuai kelas Anda.');
        }

        $dibukaPada = $attendanceSession->dibuka_pada;
        $ditutupPada = $attendanceSession->ditutup_pada;

        if ($dibukaPada && now()->lt($dibukaPada)) {
            return back()->with('error', 'Absensi belum dibuka. Tunggu sampai jadwal dimulai.');
        }

        if ($ditutupPada && now()->gt($ditutupPada)) {
            Attendance::query()->updateOrCreate(
                [
                    'attendance_session_id' => $attendanceSession->id,
                    'student_id' => $student->id,
                ],
                [
                    'status' => 'alfa',
                    'keterangan' => 'Tidak menekan tombol absen sampai batas waktu.',
                ]
            );

            return back()->with('error', 'Waktu absensi sudah lewat. Status dicatat sebagai Alfa.');
        }

        $exists = Attendance::query()
            ->where('attendance_session_id', $attendanceSession->id)
            ->where('student_id', $student->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Absensi sudah direkam untuk sesi ini.');
        }

        Attendance::query()->create(
            [
                'attendance_session_id' => $attendanceSession->id,
                'student_id' => $student->id,
                'status' => 'hadir',
                'keterangan' => 'Hadir melalui tombol absen siswa.',
            ]
        );

        return back()->with('success', 'Absensi berhasil disimpan.');
    }

    private function autoMarkAlphaForExpiredSessions(?int $schoolClassId, ?int $studentId): void
    {
        if (! $schoolClassId || ! $studentId) {
            return;
        }

        $expiredSessions = AttendanceSession::query()
            ->where('is_open', true)
            ->whereNotNull('ditutup_pada')
            ->where('ditutup_pada', '<', now())
            ->whereHas('teacherSubjectClass', fn ($q) => $q->where('school_class_id', $schoolClassId))
            ->whereDoesntHave('attendances', fn ($q) => $q->where('student_id', $studentId))
            ->get(['id', 'dibuka_pada']);

        foreach ($expiredSessions as $session) {
            if ($this->resolveHolidayForSession($session)) {
                continue;
            }

            Attendance::query()->updateOrCreate(
                [
                    'attendance_session_id' => $session->id,
                    'student_id' => $studentId,
                ],
                [
                    'status' => 'alfa',
                    'keterangan' => 'Tidak menekan tombol absen sampai batas waktu.',
                ]
            );
        }
    }

    private function resolveSessionStatus(AttendanceSession $session, ?Attendance $attendance, ?SchoolHoliday $holiday): string
    {
        if ($holiday) {
            return 'libur';
        }

        if ($attendance) {
            return 'tercatat';
        }

        if ($session->dibuka_pada && now()->lt($session->dibuka_pada)) {
            return 'terjadwal';
        }

        if ($session->ditutup_pada && now()->gt($session->ditutup_pada)) {
            return 'terlewat';
        }

        return 'berlangsung';
    }

    private function resolveHolidayForSession(AttendanceSession $session): ?SchoolHoliday
    {
        if (! $session->dibuka_pada) {
            return null;
        }

        return SchoolHoliday::holidayOnDate($session->dibuka_pada);
    }
}
