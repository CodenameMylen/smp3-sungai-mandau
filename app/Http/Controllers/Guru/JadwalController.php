<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\AttendanceSession;
use App\Models\FinalGrade;
use App\Models\Meeting;
use App\Models\Schedule;
use App\Models\SchoolHoliday;
use App\Models\Task;
use App\Models\TeacherSubjectClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
        $teacher = auth()->user()->teacher;
        $teacherId = $teacher?->id;
        $semester = $request->query('semester');
        $q = trim((string) $request->query('q', ''));
        $viewMode = $request->query('view', 'list');
        if (! in_array($viewMode, ['list', 'grid'], true)) {
            $viewMode = 'list';
        }

        $query = TeacherSubjectClass::query()
            ->select('teacher_subject_classes.*')
            ->selectSub(
                DB::table('class_students')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('class_students.school_class_id', 'teacher_subject_classes.school_class_id'),
                'students_count'
            )
            ->with([
                'subject:id,kode,nama',
                'schoolClass:id,nama',
                'schedules' => fn ($scheduleQuery) => $scheduleQuery->orderBy('hari_ke')->orderBy('jam_mulai'),
            ])
            ->withCount('tasks')
            ->where('teacher_id', $teacherId);

        if ($semester) {
            $query->where('semester', $semester);
        }

        if ($q !== '') {
            // Mapping hari
            $dayMap = [
                'senin' => 1,
                'selasa' => 2,
                'rabu' => 3,
                'kamis' => 4,
                'jumat' => 5,
                'juma\'at' => 5,
                'sabtu' => 6,
                'minggu' => 7,
            ];
            $matchedDays = [];
            $lowerQ = strtolower($q);
            foreach ($dayMap as $dayName => $dayNum) {
                if (str_contains($dayName, $lowerQ) || str_contains($lowerQ, $dayName)) {
                    $matchedDays[] = $dayNum;
                }
            }

            // Normalisasi kandidat nama kelas
            $candidates = [$q];
            if (preg_match('/^(.*?)\b(\d+)$/', $q, $match)) {
                $base = trim($match[1]);
                $num = (int) $match[2];
                if ($num >= 1 && $num <= 26) {
                    $letter = chr(ord('A') + $num - 1);
                    $candidates[] = $base . ' ' . $letter;
                }
            }
            if (preg_match('/^(.*?)\b([A-Z])$/i', $q, $match)) {
                $base = trim($match[1]);
                $letter = strtoupper($match[2]);
                $num = (ord($letter) - ord('A')) + 1;
                $candidates[] = $base . ' ' . $num;
            }
            $candidates = array_unique($candidates);

            $query->where(function ($nestedQuery) use ($q, $candidates, $matchedDays): void {
                // 1. Cari berdasarkan mapel
                $nestedQuery->whereHas('subject', function ($subjectQuery) use ($q) {
                    $subjectQuery->where('nama', 'like', '%'.$q.'%')
                        ->orWhere('kode', 'like', '%'.$q.'%');
                });

                // 2. Cari berdasarkan kelas (dengan semua kandidat normalisasi)
                $nestedQuery->orWhereHas('schoolClass', function ($classQuery) use ($candidates) {
                    $classQuery->where(function ($inner) use ($candidates) {
                        foreach ($candidates as $index => $candidate) {
                            if ($index === 0) {
                                $inner->where('nama', 'like', '%'.$candidate.'%');
                            } else {
                                $inner->orWhere('nama', 'like', '%'.$candidate.'%');
                            }
                        }
                    });
                });

                // 3. Cari berdasarkan jadwal (ruangan atau hari)
                $nestedQuery->orWhereHas('schedules', function ($scheduleQuery) use ($q, $matchedDays) {
                    $scheduleQuery->where('ruangan', 'like', '%'.$q.'%');
                    if (!empty($matchedDays)) {
                        $scheduleQuery->orWhereIn('hari_ke', $matchedDays);
                    }
                });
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
            ->where('teacher_id', $teacherId)
            ->select('semester')
            ->distinct()
            ->orderBy('semester')
            ->pluck('semester');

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

        $jadwalHariIni->transform(function ($jadwal) {
            $jadwal->kelas_label = $this->normalizeClassName($jadwal->nama_kelas);

            return $jadwal;
        });

        return view('guru.jadwal.index', [
            'items' => $items,
            'jadwalHariIni' => $jadwalHariIni,
            'semesterOptions' => $semesterOptions,
            'selectedSemester' => $semester,
            'q' => $q,
            'viewMode' => $viewMode,
            'todayLabel' => self::LABEL_HARI[$todayNumber] ?? 'Hari Ini',
            'labelHari' => self::LABEL_HARI,
        ]);
    }

    public function show(Request $request, TeacherSubjectClass $teacherSubjectClass): View
    {
        $teacher = auth()->user()->teacher;
        abort_unless($teacher && $teacherSubjectClass->teacher_id === $teacher->id, 403);

        $teacherSubjectClass->load([
            'subject:id,kode,nama',
            'schoolClass:id,nama',
            'schedules' => fn ($scheduleQuery) => $scheduleQuery->orderBy('hari_ke')->orderBy('jam_mulai'),
        ]);
        $teacherSubjectClass->kelas_label = $this->normalizeClassName($teacherSubjectClass->schoolClass?->nama);

        $attendanceSessions = AttendanceSession::query()
            ->where('teacher_subject_class_id', $teacherSubjectClass->id)
            ->with('meeting:id,pertemuan_ke,topik,catatan')
            ->withCount('attendances')
            ->orderBy('dibuka_pada')
            ->orderBy('id')
            ->get();

        $pertemuanCounter = 0;
        $attendanceSessions = $attendanceSessions->map(function (AttendanceSession $session) use (&$pertemuanCounter) {
            $meetingPertemuan = $session->meeting?->pertemuan_ke ? (int) $session->meeting->pertemuan_ke : null;
            if ($meetingPertemuan) {
                $pertemuanCounter = max($pertemuanCounter, $meetingPertemuan);
                $session->pertemuan_ke = $meetingPertemuan;
            } else {
                $pertemuanCounter++;
                $session->pertemuan_ke = $pertemuanCounter;
            }

            $session->holiday_info = $this->resolveHolidayForSession($session);
            $session->status_label = $this->determineSessionStatus($session);
            $session->durasi_menit = ($session->dibuka_pada && $session->ditutup_pada)
                ? $session->dibuka_pada->diffInMinutes($session->ditutup_pada)
                : 30;

            return $session;
        });

        $attendanceSessionsDisplay = $attendanceSessions
            ->sortByDesc('dibuka_pada')
            ->values();

        $selectedSessionId = (int) $request->query('sesi_absen', 0);
        $selectedSession = $attendanceSessionsDisplay->firstWhere('id', $selectedSessionId)
            ?? $attendanceSessionsDisplay->first();

        $classStudentsQuery = DB::table('class_students')
            ->join('students', 'students.id', '=', 'class_students.student_id')
            ->join('users', 'users.id', '=', 'students.user_id')
            ->leftJoin('final_grades', function ($join) use ($teacherSubjectClass): void {
                $join
                    ->on('final_grades.student_id', '=', 'students.id')
                    ->where('final_grades.teacher_subject_class_id', '=', $teacherSubjectClass->id);
            })
            ->where('class_students.school_class_id', '=', $teacherSubjectClass->school_class_id);

        if ($selectedSession) {
            $classStudentsQuery->leftJoin('attendances as absensi_terpilih', function ($join) use ($selectedSession): void {
                $join
                    ->on('absensi_terpilih.student_id', '=', 'students.id')
                    ->where('absensi_terpilih.attendance_session_id', '=', $selectedSession->id);
            });
        }

        $attendanceColumns = $selectedSession
            ? [
                DB::raw('absensi_terpilih.status as attendance_status'),
                DB::raw('absensi_terpilih.keterangan as attendance_keterangan'),
                DB::raw('absensi_terpilih.created_at as attendance_recorded_at'),
            ]
            : [
                DB::raw('NULL as attendance_status'),
                DB::raw('NULL as attendance_keterangan'),
                DB::raw('NULL as attendance_recorded_at'),
            ];

        $classStudents = $classStudentsQuery
            ->select(
                'students.id as student_id',
                'students.nis',
                'users.name as nama_siswa',
                'final_grades.nilai_akhir',
                'final_grades.akreditasi',
                ...$attendanceColumns
            )
            ->orderBy('users.name')
            ->get();

        $rekapAbsensi = [
            'hadir' => 0,
            'izin' => 0,
            'sakit' => 0,
            'alfa' => 0,
            'belum' => 0,
        ];

        $isHolidaySession = $selectedSession && $selectedSession->status_label === 'libur';

        if (! $isHolidaySession) {
            foreach ($classStudents as $student) {
                $status = $student->attendance_status;
                if ($status && array_key_exists($status, $rekapAbsensi)) {
                    $rekapAbsensi[$status]++;
                } else {
                    $rekapAbsensi['belum']++;
                }
            }
        }

        $qNilai = trim((string) $request->query('q_nilai', ''));
        $nilaiStudents = $classStudents;
        if ($qNilai !== '') {
            $nilaiStudents = $classStudents
                ->filter(function ($student) use ($qNilai): bool {
                    return stripos((string) $student->nama_siswa, $qNilai) !== false
                        || stripos((string) $student->nis, $qNilai) !== false;
                })
                ->values();
        }

        $meetingOptions = Meeting::query()
            ->whereHas('schedule', fn ($query) => $query->where('teacher_subject_class_id', $teacherSubjectClass->id))
            ->orderBy('pertemuan_ke')
            ->get(['id', 'pertemuan_ke', 'topik']);

        return view('guru.jadwal.show', [
            'item' => $teacherSubjectClass,
            'tasks' => Task::query()
                ->with('meeting:id,pertemuan_ke,topik')
                ->where('teacher_subject_class_id', $teacherSubjectClass->id)
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'classStudents' => $classStudents,
            'nilaiStudents' => $nilaiStudents,
            'qNilai' => $qNilai,
            'attendanceSessions' => $attendanceSessionsDisplay,
            'selectedSession' => $selectedSession,
            'rekapAbsensi' => $rekapAbsensi,
            'defaultOpenTime' => now()->addMinutes(15)->seconds(0)->format('Y-m-d\TH:i'),
            'meetingOptions' => $meetingOptions,
            'labelHari' => self::LABEL_HARI,
        ]);
    }

    public function storeTask(Request $request, TeacherSubjectClass $teacherSubjectClass): RedirectResponse|JsonResponse
    {
        $teacher = auth()->user()->teacher;
        abort_unless($teacher && $teacherSubjectClass->teacher_id === $teacher->id, 403);

        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'deadline' => ['required', 'date'],
            'meeting_id' => ['nullable', 'integer'],
        ]);

        $meetingId = null;
        if ($request->filled('meeting_id')) {
            $meetingId = Meeting::query()
                ->where('id', (int) $request->meeting_id)
                ->whereHas('schedule', fn ($query) => $query->where('teacher_subject_class_id', $teacherSubjectClass->id))
                ->value('id');

            if (! $meetingId) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Pertemuan tidak valid untuk kelas ini.',
                    ], 422);
                }

                return back()->with('error', 'Pertemuan tidak valid untuk kelas ini.');
            }
        }

        $task = Task::query()->create([
            'meeting_id' => $meetingId,
            'teacher_subject_class_id' => $teacherSubjectClass->id,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => $request->deadline,
            'bobot_nilai' => 0,
        ]);

        if ($request->expectsJson()) {
            $task->load('meeting:id,pertemuan_ke,topik');

            return response()->json([
                'message' => 'Tugas berhasil ditambahkan.',
                'task' => [
                    'id' => $task->id,
                    'judul' => (string) $task->judul,
                    'deskripsi' => (string) $task->deskripsi,
                    'deadline_label' => Carbon::parse($task->deadline)->format('d M Y H:i'),
                    'meeting_label' => $task->meeting
                        ? 'Pertemuan '.$task->meeting->pertemuan_ke.' - '.$task->meeting->topik
                        : 'Belum ditautkan ke pertemuan',
                ],
                'total_tugas' => Task::query()->where('teacher_subject_class_id', $teacherSubjectClass->id)->count(),
            ], 201);
        }

        return back()->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function storeFinalGrade(Request $request, TeacherSubjectClass $teacherSubjectClass): RedirectResponse|JsonResponse
    {
        $teacher = auth()->user()->teacher;
        abort_unless($teacher && $teacherSubjectClass->teacher_id === $teacher->id, 403);

        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'nilai_akhir' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $studentBelongsToClass = DB::table('class_students')
            ->where('school_class_id', $teacherSubjectClass->school_class_id)
            ->where('student_id', (int) $request->student_id)
            ->exists();

        if (! $studentBelongsToClass) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Siswa tidak terdaftar pada kelas ini.',
                ], 422);
            }

            return back()->with('error', 'Siswa tidak terdaftar pada kelas ini.');
        }

        $nilai = (float) $request->nilai_akhir;
        $akreditasi = match (true) {
            $nilai >= 90 => 'A',
            $nilai >= 85 => 'A-',
            $nilai >= 75 => 'B',
            default => 'C',
        };

        FinalGrade::query()->updateOrCreate(
            [
                'teacher_subject_class_id' => $teacherSubjectClass->id,
                'student_id' => $request->student_id,
            ],
            [
                'nilai_akhir' => $nilai,
                'akreditasi' => $akreditasi,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Nilai akhir berhasil disimpan.',
                'nilai' => [
                    'angka' => number_format($nilai, 2),
                    'akreditasi' => $akreditasi,
                    'label' => number_format($nilai, 2).' ('.$akreditasi.')',
                ],
            ]);
        }

        return back()->with('success', 'Nilai akhir berhasil disimpan.');
    }

    private function determineSessionStatus(AttendanceSession $session): string
    {
        if ($session->holiday_info) {
            return 'libur';
        }

        $now = Carbon::now();
        $dibukaPada = $session->dibuka_pada;
        $ditutupPada = $session->ditutup_pada;

        if (! $session->is_open) {
            return 'ditutup';
        }

        if ($dibukaPada && $now->lt($dibukaPada)) {
            return 'terjadwal';
        }

        if ($ditutupPada && $now->gt($ditutupPada)) {
            return 'ditutup';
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
}
