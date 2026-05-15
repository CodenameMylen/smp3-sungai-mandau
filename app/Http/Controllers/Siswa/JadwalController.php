<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Schedule;
use App\Models\SchoolHoliday;
use App\Models\Task;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class JadwalController extends Controller
{
    private const LABEL_HARI = [
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
        7 => 'Minggu',
    ];

    public function index(Request $request): View
    {
        $student = auth()->user()->student?->load('schoolClass');
        $schoolClassId = (int) ($student?->school_class_id ?? 0);
        $accessibleClassIds = $this->resolveAccessibleClassIds((int) ($student?->id ?? 0), $schoolClassId);
        $defaultSemester = $student?->schoolClass?->semester;
        $defaultClassLevel = $this->convertTingkatToClassLevel((int) ($student?->schoolClass?->tingkat ?? 0));

        $semester = $request->query('semester', $defaultSemester);
        $selectedClassLevel = $request->query('kelas', $defaultClassLevel);
        $q = trim((string) $request->query('q', ''));

        $query = TeacherSubjectClass::query()
            ->with([
                'subject:id,kode,nama',
                'teacher.user:id,name',
                'schoolClass:id,nama,tingkat,jurusan_id',
                'schedules' => fn ($scheduleQuery) => $scheduleQuery->orderBy('hari_ke')->orderBy('jam_mulai'),
            ]);

        if ($accessibleClassIds->isNotEmpty()) {
            $query->whereIn('school_class_id', $accessibleClassIds->all());
        } else {
            $query->whereRaw('1 = 0');
        }

        $tingkatFilter = $this->convertClassLevelToTingkat($selectedClassLevel);
        if ($tingkatFilter !== null) {
            $query->whereHas('schoolClass', function ($classQuery) use ($tingkatFilter): void {
                $classQuery->where('tingkat', $tingkatFilter);
            });
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        if ($q !== '') {
            $query->whereHas('subject', function ($subjectQuery) use ($q): void {
                $subjectQuery
                    ->where('nama', 'like', '%'.$q.'%')
                    ->orWhere('kode', 'like', '%'.$q.'%');
            });
        }

        $items = $query
            ->orderBy('semester')
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        $items->getCollection()->transform(function ($item) {
            $item->kelas_label = $this->normalizeClassName($item->schoolClass?->nama);

            return $item;
        });

        $semesterOptions = TeacherSubjectClass::query()
            ->when(
                $accessibleClassIds->isNotEmpty(),
                fn ($semesterQuery) => $semesterQuery->whereIn('school_class_id', $accessibleClassIds->all()),
                fn ($semesterQuery) => $semesterQuery->whereRaw('1 = 0')
            )
            ->select('semester')
            ->distinct()
            ->orderBy('semester')
            ->pluck('semester');

        $classLevelOptions = TeacherSubjectClass::query()
            ->join('school_classes', 'school_classes.id', '=', 'teacher_subject_classes.school_class_id')
            ->when(
                $accessibleClassIds->isNotEmpty(),
                fn ($classQuery) => $classQuery->whereIn('teacher_subject_classes.school_class_id', $accessibleClassIds->all()),
                fn ($classQuery) => $classQuery->whereRaw('1 = 0')
            )
            ->select('school_classes.tingkat')
            ->distinct()
            ->orderBy('school_classes.tingkat')
            ->pluck('school_classes.tingkat')
            ->map(fn ($tingkat) => $this->convertTingkatToClassLevel((int) $tingkat))
            ->filter()
            ->unique()
            ->values();

        $summaryLabel = $this->buildSummaryLabel($semester, $selectedClassLevel);

        $todayNumber = now()->dayOfWeekIso;

        $jadwalHariIniQuery = Schedule::query()
            ->select(
                'schedules.jam_mulai',
                'schedules.jam_selesai',
                'schedules.ruangan',
                'subjects.nama as nama_mapel',
                'users.name as nama_guru'
            )
            ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'schedules.teacher_subject_class_id')
            ->join('school_classes', 'school_classes.id', '=', 'teacher_subject_classes.school_class_id')
            ->join('subjects', 'subjects.id', '=', 'teacher_subject_classes.subject_id')
            ->join('teachers', 'teachers.id', '=', 'teacher_subject_classes.teacher_id')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->where('schedules.hari_ke', $todayNumber)
            ->orderBy('schedules.jam_mulai');

        if ($accessibleClassIds->isNotEmpty()) {
            $jadwalHariIniQuery->whereIn('teacher_subject_classes.school_class_id', $accessibleClassIds->all());
        } else {
            $jadwalHariIniQuery->whereRaw('1 = 0');
        }

        if ($tingkatFilter !== null) {
            $jadwalHariIniQuery->where('school_classes.tingkat', $tingkatFilter);
        }

        if ($semester) {
            $jadwalHariIniQuery->where('teacher_subject_classes.semester', $semester);
        }

        $jadwalHariIni = $jadwalHariIniQuery->get();

        return view('siswa.jadwal.index', [
            'items' => $items,
            'jadwalHariIni' => $jadwalHariIni,
            'semesterOptions' => $semesterOptions,
            'classLevelOptions' => $classLevelOptions,
            'selectedSemester' => $semester,
            'selectedClassLevel' => $selectedClassLevel,
            'summaryLabel' => $summaryLabel,
            'q' => $q,
            'labelHari' => self::LABEL_HARI,
            'todayLabel' => self::LABEL_HARI[$todayNumber] ?? 'Hari Ini',
        ]);
    }

    public function show(TeacherSubjectClass $teacherSubjectClass): View|RedirectResponse
    {
        $student = auth()->user()->student;
        $accessibleClassIds = $this->resolveAccessibleClassIds((int) ($student?->id ?? 0), (int) ($student?->school_class_id ?? 0));

        if (! $student || ! $accessibleClassIds->contains((int) $teacherSubjectClass->school_class_id)) {
            return redirect()
                ->route('siswa.jadwal.index')
                ->with('error', 'Jadwal yang Anda buka tidak termasuk kelas Anda atau data kelas belum sinkron.');
        }

        $teacherSubjectClass->load([
            'subject:id,kode,nama',
            'teacher.user:id,name',
            'schoolClass:id,nama',
            'schedules' => fn ($scheduleQuery) => $scheduleQuery->orderBy('hari_ke')->orderBy('jam_mulai'),
        ]);
        $teacherSubjectClass->kelas_label = $this->normalizeClassName($teacherSubjectClass->schoolClass?->nama);

        $this->autoMarkAlphaForExpiredSessions($teacherSubjectClass->id, $student->id);

        $attendanceSessions = AttendanceSession::query()
            ->with([
                'meeting:id,pertemuan_ke,topik,catatan',
                'attendances' => fn ($query) => $query->where('student_id', $student->id),
            ])
            ->where('teacher_subject_class_id', $teacherSubjectClass->id)
            ->orderBy('dibuka_pada')
            ->get();

        $tasks = Task::query()
            ->select(
                'tasks.*',
                'task_submissions.submitted_at as submitted_at_siswa',
                'task_submissions.status_pengumpulan as status_pengumpulan_siswa',
                'task_submissions.nilai as nilai_siswa'
            )
            ->leftJoin('task_submissions', function ($join) use ($student): void {
                $join
                    ->on('task_submissions.task_id', '=', 'tasks.id')
                    ->where('task_submissions.student_id', '=', $student->id);
            })
            ->where('tasks.teacher_subject_class_id', $teacherSubjectClass->id)
            ->orderBy('tasks.deadline')
            ->get();

        $tasks = $tasks->map(function ($task) {
            $task->judul_tampil = $this->normalizeClassLabelInText((string) $task->judul);
            $task->deskripsi_tampil = $this->normalizeClassLabelInText((string) $task->deskripsi);

            return $task;
        });

        $pertemuanItems = $this->buildPertemuanItems($attendanceSessions, $tasks);

        $submissionStats = (object) [
            'tepat_waktu' => (int) $tasks->where('status_pengumpulan_siswa', 'tepat_waktu')->count(),
            'terlambat' => (int) $tasks->where('status_pengumpulan_siswa', 'terlambat')->count(),
        ];

        $pertemuanSummary = [
            'total' => (int) $pertemuanItems->count(),
            'hadir' => (int) $pertemuanItems->where('attendance_status', 'tercatat')->count(),
            'belum_absen' => (int) $pertemuanItems
                ->whereIn('attendance_status', ['berlangsung', 'terjadwal', 'terlewat'])
                ->count(),
            'total_tugas' => (int) $tasks->count(),
            'tugas_terkumpul' => (int) $tasks->whereNotNull('status_pengumpulan_siswa')->count(),
        ];

        return view('siswa.jadwal.show', [
            'jadwal' => $teacherSubjectClass,
            'pertemuanItems' => $pertemuanItems,
            'tasks' => $tasks,
            'pertemuanSummary' => $pertemuanSummary,
            'submissionStats' => $submissionStats,
            'labelHari' => self::LABEL_HARI,
        ]);
    }

    private function autoMarkAlphaForExpiredSessions(int $teacherSubjectClassId, int $studentId): void
    {
        $expiredSessions = AttendanceSession::query()
            ->where('is_open', true)
            ->whereNotNull('ditutup_pada')
            ->where('ditutup_pada', '<', now())
            ->where('teacher_subject_class_id', $teacherSubjectClassId)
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

    private function resolveAttendanceStatus(AttendanceSession $session, ?Attendance $attendance): string
    {
        if ($this->resolveHolidayForSession($session)) {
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

    private function buildPertemuanItems(Collection $attendanceSessions, Collection $tasks): Collection
    {
        $tasksByMeeting = $tasks
            ->whereNotNull('meeting_id')
            ->groupBy('meeting_id');

        $unassignedTaskLookup = $tasks
            ->whereNull('meeting_id')
            ->pluck('id')
            ->flip()
            ->all();

        $items = collect();
        $pertemuanCounter = 0;
        $prevBoundary = null;

        foreach ($attendanceSessions as $session) {
            $meeting = $session->meeting;
            $meetingPertemuan = $meeting?->pertemuan_ke ? (int) $meeting->pertemuan_ke : null;
            if ($meetingPertemuan) {
                $pertemuanCounter = max($pertemuanCounter, $meetingPertemuan);
                $pertemuanKe = $meetingPertemuan;
            } else {
                $pertemuanCounter++;
                $pertemuanKe = $pertemuanCounter;
            }

            $attendance = $session->attendances->first();
            $attendanceStatus = $this->resolveAttendanceStatus($session, $attendance);
            $session->status_absensi = $attendanceStatus;
            $session->bisa_absen = $attendanceStatus === 'berlangsung' && ! $attendance;
            $session->attendance_saya = $attendance;
            $session->holiday_info = $this->resolveHolidayForSession($session);

            if ($meeting && isset($tasksByMeeting[$meeting->id])) {
                $sessionTasks = $tasksByMeeting[$meeting->id]->values();
            } else {
                $currentBoundary = $session->ditutup_pada ?? $session->dibuka_pada;
                $sessionTasks = $tasks
                    ->whereNull('meeting_id')
                    ->filter(function ($task) use (&$unassignedTaskLookup, $prevBoundary, $currentBoundary): bool {
                        if (! isset($unassignedTaskLookup[$task->id])) {
                            return false;
                        }

                        $deadline = $task->deadline instanceof Carbon
                            ? $task->deadline
                            : Carbon::parse((string) $task->deadline);

                        if ($prevBoundary && $deadline->lte($prevBoundary)) {
                            return false;
                        }

                        if ($currentBoundary && $deadline->gt($currentBoundary)) {
                            return false;
                        }

                        return true;
                    })
                    ->values();

                foreach ($sessionTasks as $sessionTask) {
                    unset($unassignedTaskLookup[$sessionTask->id]);
                }
            }

            $prevBoundary = $session->ditutup_pada ?? $session->dibuka_pada;

            $items->push((object) [
                'pertemuan_ke' => $pertemuanKe,
                'topik' => $meeting?->topik ?? ('Pertemuan '.$pertemuanKe),
                'materi' => $meeting?->catatan,
                'jenis_aktivitas' => $this->resolveJenisPertemuan($meeting?->catatan, $sessionTasks->count()),
                'session' => $session,
                'attendance_status' => $attendanceStatus,
                'attendance' => $attendance,
                'tasks' => $sessionTasks,
            ]);
        }

        $remainingTasks = $tasks
            ->whereNull('meeting_id')
            ->filter(fn ($task): bool => isset($unassignedTaskLookup[$task->id]))
            ->values();

        if ($remainingTasks->isNotEmpty()) {
            $pertemuanCounter++;
            $items->push((object) [
                'pertemuan_ke' => $pertemuanCounter,
                'topik' => 'Tugas Tambahan',
                'materi' => null,
                'jenis_aktivitas' => 'Tugas',
                'session' => null,
                'attendance_status' => 'tanpa_absensi',
                'attendance' => null,
                'tasks' => $remainingTasks,
            ]);
        }

        return $items
            ->sortByDesc(function ($item) {
                $openedAt = $item->session?->dibuka_pada;

                return $openedAt instanceof Carbon ? $openedAt->timestamp : 0;
            })
            ->values();
    }

    private function resolveHolidayForSession(AttendanceSession $session): ?SchoolHoliday
    {
        if (! $session->dibuka_pada) {
            return null;
        }

        return SchoolHoliday::holidayOnDate($session->dibuka_pada);
    }

    private function resolveJenisPertemuan(?string $materi, int $taskCount): string
    {
        $hasMateri = trim((string) $materi) !== '';
        $hasTask = $taskCount > 0;

        if ($hasMateri && $hasTask) {
            return 'Materi & Tugas';
        }

        if ($hasMateri) {
            return 'Materi';
        }

        if ($hasTask) {
            return 'Tugas';
        }

        return 'Informasi';
    }

    private function normalizeClassName(?string $className): string
    {
        if (! $className) {
            return '-';
        }

        if (preg_match('/\s([A-Z])$/', $className, $match) !== 1) {
            return $className;
        }

        $suffix = $match[1];
        $number = (ord($suffix) - ord('A')) + 1;

        if ($number < 1 || $number > 26) {
            return $className;
        }

        return preg_replace('/\s[A-Z]$/', ' '.$number, $className) ?? $className;
    }

    private function normalizeClassLabelInText(string $text): string
    {
        if ($text === '') {
            return $text;
        }

        $result = preg_replace_callback(
            '/\b(X|XI|XII)\s+([A-Z]{2,})\s+([A-Z])\b/u',
            function (array $matches): string {
                $num = $this->suffixLetterToNumber($matches[3]);

                return $num ? $matches[1].' '.$matches[2].' '.$num : $matches[0];
            },
            $text
        );

        return is_string($result) ? $result : $text;
    }

    private function suffixLetterToNumber(string $suffix): ?int
    {
        if ($suffix === '' || strlen($suffix) !== 1) {
            return null;
        }

        $ascii = ord($suffix);
        if ($ascii < ord('A') || $ascii > ord('Z')) {
            return null;
        }

        return ($ascii - ord('A')) + 1;
    }

    private function convertClassLevelToTingkat(?string $classLevel): ?int
    {
        if ($classLevel === null || $classLevel === '') {
            return null;
        }

        $level = (int) $classLevel;
        if ($level < 1 || $level > 3) {
            return null;
        }

        return $level + 9;
    }

    private function convertTingkatToClassLevel(int $tingkat): ?string
    {
        if ($tingkat < 10 || $tingkat > 12) {
            return null;
        }

        return (string) ($tingkat - 9);
    }

    private function buildSummaryLabel(?string $semester, ?string $classLevel): string
    {
        $parts = [];

        if ($semester) {
            $semesterNumber = match ($semester) {
                'ganjil' => 1,
                'genap' => 2,
                default => null,
            };

            if ($semesterNumber !== null) {
                $parts[] = 'Semester '.$semesterNumber.' ('.ucfirst($semester).')';
            } else {
                $parts[] = 'Semester '.ucfirst($semester);
            }
        }

        if ($classLevel) {
            $parts[] = 'Kelas '.$classLevel;
        }

        return $parts !== [] ? implode(' - ', $parts) : 'Semua Kelas & Semester';
    }

    private function resolveAccessibleClassIds(int $studentId, int $fallbackClassId): Collection
    {
        $classIds = collect();

        if ($studentId > 0) {
            $classIds = DB::table('class_students')
                ->where('student_id', $studentId)
                ->pluck('school_class_id')
                ->map(fn ($id) => (int) $id)
                ->filter(fn (int $id): bool => $id > 0)
                ->unique()
                ->values();
        }

        if ($classIds->isEmpty() && $fallbackClassId > 0) {
            return collect([$fallbackClassId]);
        }

        return $classIds;
    }
}
