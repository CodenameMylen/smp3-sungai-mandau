<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Meeting;
use App\Models\Schedule;
use App\Models\SchoolHoliday;
use App\Models\TeacherSubjectClass;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AbsensiController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('guru.jadwal.index');
    }

    public function openSession(Request $request): RedirectResponse
    {
        $teacher = auth()->user()->teacher;

        $request->validate([
            'teacher_subject_class_id' => ['required', 'exists:teacher_subject_classes,id'],
            'dibuka_pada' => ['required', 'date'],
            'durasi_menit' => ['required', 'integer', 'min:5', 'max:240'],
            'topik_pertemuan' => ['nullable', 'string', 'max:255'],
            'materi_pertemuan' => ['nullable', 'string'],
        ]);

        $kelasMapel = TeacherSubjectClass::query()
            ->where('id', $request->teacher_subject_class_id)
            ->where('teacher_id', $teacher?->id)
            ->first();

        if (! $kelasMapel) {
            return back()->with('error', 'Kelas mapel tidak valid untuk akun guru ini.');
        }

        $dibukaPada = Carbon::parse($request->dibuka_pada, config('app.timezone'));
        $ditutupPada = $dibukaPada->copy()->addMinutes((int) $request->durasi_menit);

        if ($ditutupPada->lte($dibukaPada)) {
            return back()->with('error', 'Rentang waktu absensi tidak valid.');
        }

        $holiday = SchoolHoliday::holidayOnDate($dibukaPada);
        if ($holiday) {
            return back()->with(
                'error',
                'Sesi absensi tidak bisa dibuka pada hari libur "'.$holiday->nama.'".'
            );
        }

        $openSessionExists = AttendanceSession::query()
            ->where('teacher_subject_class_id', $kelasMapel->id)
            ->where('is_open', true)
            ->where(function ($query) use ($dibukaPada, $ditutupPada): void {
                $query
                    ->whereNull('ditutup_pada')
                    ->orWhere(function ($overlapQuery) use ($dibukaPada, $ditutupPada): void {
                        $overlapQuery
                            ->where('dibuka_pada', '<', $ditutupPada)
                            ->where('ditutup_pada', '>', $dibukaPada);
                    });
            })
            ->exists();

        if ($openSessionExists) {
            return back()->with('error', 'Ada sesi absensi lain yang bentrok pada rentang waktu tersebut.');
        }

        $meeting = $this->createMeetingForSession(
            $kelasMapel,
            $dibukaPada,
            $ditutupPada,
            (string) $request->input('topik_pertemuan', ''),
            (string) $request->input('materi_pertemuan', '')
        );

        $session = AttendanceSession::query()->create([
            'meeting_id' => $meeting?->id,
            'teacher_subject_class_id' => $kelasMapel->id,
            'dibuka_pada' => $dibukaPada,
            'ditutup_pada' => $ditutupPada,
            'is_open' => true,
        ]);

        return redirect()->route('guru.jadwal.show', [
            'teacherSubjectClass' => $kelasMapel->id,
            'sesi_absen' => $session->id,
        ])->with(
            'success',
            'Sesi absensi dijadwalkan: '.$dibukaPada->format('d M Y H:i').' - '.$ditutupPada->format('H:i')
        );
    }

    public function updateSession(Request $request, AttendanceSession $attendanceSession): RedirectResponse
    {
        $teacher = auth()->user()->teacher;

        $request->validate([
            'dibuka_pada' => ['required', 'date'],
            'durasi_menit' => ['required', 'integer', 'min:5', 'max:240'],
            'topik_pertemuan' => ['nullable', 'string', 'max:255'],
            'materi_pertemuan' => ['nullable', 'string'],
        ]);

        $attendanceSession->load('teacherSubjectClass');
        $kelasMapel = $attendanceSession->teacherSubjectClass;

        if (! $kelasMapel || $kelasMapel->teacher_id !== $teacher?->id) {
            return back()->with('error', 'Sesi absensi tidak valid untuk akun guru ini.');
        }

        $dibukaPada = Carbon::parse($request->dibuka_pada, config('app.timezone'));
        $ditutupPada = $dibukaPada->copy()->addMinutes((int) $request->durasi_menit);

        if ($ditutupPada->lte($dibukaPada)) {
            return back()->with('error', 'Rentang waktu absensi tidak valid.');
        }

        $holiday = SchoolHoliday::holidayOnDate($dibukaPada);
        if ($holiday) {
            return back()->with(
                'error',
                'Jadwal tidak bisa dipindah ke hari libur "'.$holiday->nama.'".'
            );
        }

        $hasOverlap = AttendanceSession::query()
            ->where('teacher_subject_class_id', $kelasMapel->id)
            ->where('is_open', true)
            ->where('id', '!=', $attendanceSession->id)
            ->where(function ($query) use ($dibukaPada, $ditutupPada): void {
                $query
                    ->whereNull('ditutup_pada')
                    ->orWhere(function ($overlapQuery) use ($dibukaPada, $ditutupPada): void {
                        $overlapQuery
                            ->where('dibuka_pada', '<', $ditutupPada)
                            ->where('ditutup_pada', '>', $dibukaPada);
                    });
            })
            ->exists();

        if ($hasOverlap) {
            return back()->with('error', 'Jadwal bentrok dengan sesi absensi lain.');
        }

        $meeting = $attendanceSession->meeting;
        if (! $meeting) {
            $meeting = $this->createMeetingForSession(
                $kelasMapel,
                $dibukaPada,
                $ditutupPada,
                (string) $request->input('topik_pertemuan', ''),
                (string) $request->input('materi_pertemuan', '')
            );
        } else {
            $topikInput = trim((string) $request->input('topik_pertemuan', ''));
            $meeting->update([
                'topik' => $topikInput !== '' ? $topikInput : $meeting->topik,
                'catatan' => trim((string) $request->input('materi_pertemuan', '')) ?: null,
                'tanggal_mulai' => $dibukaPada,
                'tanggal_selesai' => $ditutupPada,
            ]);
        }

        $attendanceSession->update([
            'meeting_id' => $meeting?->id,
            'dibuka_pada' => $dibukaPada,
            'ditutup_pada' => $ditutupPada,
            'is_open' => true,
        ]);

        return redirect()->route('guru.jadwal.show', [
            'teacherSubjectClass' => $kelasMapel->id,
            'sesi_absen' => $attendanceSession->id,
        ])->with(
            'success',
            'Jadwal sesi absensi diperbarui: '.$dibukaPada->format('d M Y H:i').' - '.$ditutupPada->format('H:i')
        );
    }

    public function destroySession(AttendanceSession $attendanceSession): RedirectResponse
    {
        $teacher = auth()->user()->teacher;

        $attendanceSession->load('teacherSubjectClass', 'meeting');
        $kelasMapel = $attendanceSession->teacherSubjectClass;

        if (! $kelasMapel || $kelasMapel->teacher_id !== $teacher?->id) {
            return back()->with('error', 'Sesi absensi tidak valid untuk akun guru ini.');
        }

        $meeting = $attendanceSession->meeting;
        $redirectParams = ['teacherSubjectClass' => $kelasMapel->id];

        $attendanceSession->delete();

        if (
            $meeting
            && ! AttendanceSession::query()->where('meeting_id', $meeting->id)->exists()
            && ! $meeting->tasks()->exists()
        ) {
            $meeting->delete();
        }

        return redirect()->route('guru.jadwal.show', $redirectParams)
            ->with('success', 'Sesi absensi berhasil dihapus.');
    }

    private function createMeetingForSession(
        TeacherSubjectClass $kelasMapel,
        Carbon $dibukaPada,
        Carbon $ditutupPada,
        string $topikPertemuan,
        string $materiPertemuan
    ): ?Meeting {
        $primarySchedule = Schedule::query()
            ->where('teacher_subject_class_id', $kelasMapel->id)
            ->orderBy('hari_ke')
            ->orderBy('jam_mulai')
            ->first();

        if (! $primarySchedule) {
            return null;
        }

        $lastPertemuan = Meeting::query()
            ->whereHas('schedule', fn ($query) => $query->where('teacher_subject_class_id', $kelasMapel->id))
            ->max('pertemuan_ke') ?? 0;

        $nextPertemuan = ((int) $lastPertemuan) + 1;
        $topik = trim($topikPertemuan) !== '' ? trim($topikPertemuan) : 'Pertemuan '.$nextPertemuan;
        $materi = trim($materiPertemuan) !== '' ? trim($materiPertemuan) : null;

        return Meeting::query()->create([
            'schedule_id' => $primarySchedule->id,
            'pertemuan_ke' => $nextPertemuan,
            'topik' => $topik,
            'catatan' => $materi,
            'tanggal_mulai' => $dibukaPada,
            'tanggal_selesai' => $ditutupPada,
        ]);
    }

    public function manualStore(Request $request): RedirectResponse|JsonResponse
    {
        $teacher = auth()->user()->teacher;

        $request->validate([
            'attendance_session_id' => ['required', 'exists:attendance_sessions,id'],
            'student_id' => ['required', 'exists:students,id'],
            'status' => ['required', 'in:hadir,izin,sakit,alfa'],
        ]);

        $session = AttendanceSession::query()
            ->with('teacherSubjectClass')
            ->find($request->attendance_session_id);

        if (! $session || $session->teacherSubjectClass?->teacher_id !== $teacher?->id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi absensi tidak valid untuk akun guru ini.',
                ], 403);
            }

            return back()->with('error', 'Sesi absensi tidak valid untuk akun guru ini.');
        }

        $studentBelongsToClass = DB::table('class_students')
            ->where('school_class_id', $session->teacherSubjectClass->school_class_id)
            ->where('student_id', $request->student_id)
            ->exists();

        if (! $studentBelongsToClass) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Siswa tidak terdaftar pada kelas ini.',
                ], 422);
            }

            return back()->with('error', 'Siswa tidak terdaftar pada kelas ini.');
        }

        $holiday = SchoolHoliday::holidayOnDate($session->dibuka_pada ?? now());
        if ($holiday) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Absensi tidak dapat diinput karena sesi berada pada hari libur "'.$holiday->nama.'".',
                ], 422);
            }

            return back()->with('error', 'Absensi tidak dapat diinput karena sesi berada pada hari libur "'.$holiday->nama.'".');
        }

        $attendance = Attendance::query()->updateOrCreate(
            [
                'attendance_session_id' => $request->attendance_session_id,
                'student_id' => $request->student_id,
            ],
            [
                'status' => $request->status,
                'keterangan' => $request->keterangan,
            ]
        );

        if ($request->expectsJson()) {
            $rekap = Attendance::query()
                ->selectRaw('status, COUNT(*) as total')
                ->where('attendance_session_id', $session->id)
                ->groupBy('status')
                ->pluck('total', 'status');

            $totalSiswaKelas = DB::table('class_students')
                ->where('school_class_id', $session->teacherSubjectClass->school_class_id)
                ->count();

            $totalTercatat = (int) $rekap->sum();
            $hadir = (int) ($rekap['hadir'] ?? 0);
            $izin = (int) ($rekap['izin'] ?? 0);
            $sakit = (int) ($rekap['sakit'] ?? 0);
            $alfa = (int) ($rekap['alfa'] ?? 0);
            $belum = max((int) $totalSiswaKelas - $totalTercatat, 0);

            return response()->json([
                'message' => 'Absensi manual berhasil disimpan.',
                'attendance' => [
                    'status' => (string) $attendance->status,
                    'keterangan' => $attendance->keterangan,
                    'recorded_at' => optional($attendance->updated_at)->format('d M Y H:i') ?? now()->format('d M Y H:i'),
                ],
                'rekap' => [
                    'hadir' => $hadir,
                    'izin' => $izin,
                    'sakit' => $sakit,
                    'alfa' => $alfa,
                    'belum' => $belum,
                    'izin_sakit' => $izin + $sakit,
                    'belum_alfa' => $belum + $alfa,
                ],
            ]);
        }

        return back()->with('success', 'Absensi manual berhasil disimpan.');
    }

}
