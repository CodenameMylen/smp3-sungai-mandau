<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use App\Models\SchoolHoliday;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class KalenderController extends Controller
{
    private const LABEL_HARI = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    private const INDONESIA_TIMEZONE = 'Asia/Jakarta';

    public function index(Request $request): View
    {
        $now = now();
        $month = (int) $request->query('bulan', $now->month);
        $year = (int) $request->query('tahun', $now->year);

        if ($month < 1 || $month > 12) {
            $month = $now->month;
        }

        if ($year < 2000 || $year > 2100) {
            $year = $now->year;
        }

        $teacher = $request->user()->teacher;
        $teacherId = $teacher?->id;
        $guruNama = $request->user()->name;

        $firstDay = Carbon::create($year, $month, 1, 0, 0, 0, self::INDONESIA_TIMEZONE);
        $monthStart = $firstDay->copy()->startOfMonth();
        $monthEnd = $firstDay->copy()->endOfMonth();
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $monthEnd->copy()->endOfWeek(Carbon::SUNDAY);

        $holidays = SchoolHoliday::query()
            ->active()
            ->whereDate('tanggal_mulai', '<=', $calendarEnd->toDateString())
            ->where(function ($query) use ($calendarStart): void {
                $query
                    ->whereNull('tanggal_selesai')
                    ->orWhereDate('tanggal_selesai', '>=', $calendarStart->toDateString());
            })
            ->orderBy('tanggal_mulai')
            ->get();

        $automaticNationalDays = $this->automaticNationalDays($calendarStart, $calendarEnd);
        $jadwalByHari = $this->jadwalByHari($teacherId);
        $calendarWeeks = $this->buildCalendarWeeks($calendarStart, $calendarEnd, $month, $holidays, $automaticNationalDays, $jadwalByHari);

        $prevMonth = $firstDay->copy()->subMonthNoOverflow();
        $nextMonth = $firstDay->copy()->addMonthNoOverflow();

        return view('guru.kalender.index', [
            'titleMonth' => $firstDay->translatedFormat('F Y'),
            'calendarWeeks' => $calendarWeeks,
            'dayLabels' => self::LABEL_HARI,
            'holidays' => $holidays,
            'automaticNationalDays' => $automaticNationalDays,
            'guruNama' => $guruNama,
            'month' => $month,
            'year' => $year,
            'prevMonth' => ['bulan' => $prevMonth->month, 'tahun' => $prevMonth->year],
            'nextMonth' => ['bulan' => $nextMonth->month, 'tahun' => $nextMonth->year],
            'monthScheduleCount' => (int) $jadwalByHari->flatten(1)->count(),
            'redDayCount' => (int) collect($calendarWeeks)
                ->flatten(1)
                ->where('is_current_month', true)
                ->where('is_red_day', true)
                ->count(),
        ]);
    }

    private function jadwalByHari(?int $teacherId): Collection
    {
        if (! $teacherId) {
            return collect();
        }

        return Schedule::query()
            ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'schedules.teacher_subject_class_id')
            ->join('subjects', 'subjects.id', '=', 'teacher_subject_classes.subject_id')
            ->join('school_classes', 'school_classes.id', '=', 'teacher_subject_classes.school_class_id')
            ->where('teacher_subject_classes.teacher_id', $teacherId)
            ->orderBy('schedules.hari_ke')
            ->orderBy('schedules.jam_mulai')
            ->get([
                'schedules.hari_ke',
                'schedules.jam_mulai',
                'schedules.jam_selesai',
                'subjects.nama as nama_mapel',
                'school_classes.nama as nama_kelas',
            ])
            ->groupBy('hari_ke');
    }

    private function buildCalendarWeeks(
        Carbon $start,
        Carbon $end,
        int $month,
        Collection $holidays,
        Collection $automaticNationalDays,
        Collection $jadwalByHari
    ): array {
        $weeks = [];
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            $week = [];

            for ($i = 0; $i < 7; $i++) {
                $date = $cursor->copy();
                $hariKe = $date->dayOfWeekIso;
                $jadwalHari = $jadwalByHari->get($hariKe, collect());
                $holiday = $holidays->first(fn (SchoolHoliday $item): bool => $item->coversDate($date));
                $automaticNationalDay = $automaticNationalDays->first(fn (array $item): bool => $item['tanggal']->isSameDay($date));
                $isWeekend = $date->isWeekend();
                $isRedDay = $isWeekend || $holiday !== null || $automaticNationalDay !== null;

                $redDayType = null;
                $redDayName = null;

                if ($holiday) {
                    $redDayType = 'libur';
                    $redDayName = $holiday->nama;
                } elseif ($automaticNationalDay) {
                    $redDayType = $automaticNationalDay['is_libur'] ? 'libur_nasional' : 'hari_besar';
                    $redDayName = $automaticNationalDay['nama'];
                } elseif ($isWeekend) {
                    $redDayType = 'akhir_pekan';
                    $redDayName = 'Akhir Pekan';
                }

                $week[] = [
                    'date' => $date,
                    'is_current_month' => $date->month === $month,
                    'is_today' => $date->isToday(),
                    'holiday' => $holiday,
                    'automatic_national_day' => $automaticNationalDay,
                    'is_weekend' => $isWeekend,
                    'is_red_day' => $isRedDay,
                    'red_day_type' => $redDayType,
                    'red_day_name' => $redDayName,
                    'jadwal_count' => (int) $jadwalHari->count(),
                    'jadwal_preview' => $jadwalHari
                        ->map(fn ($row) => $row->nama_mapel.' ('.$row->nama_kelas.')')
                        ->unique()
                        ->take(2)
                        ->values(),
                ];

                $cursor->addDay();
            }

            $weeks[] = $week;
        }

        return $weeks;
    }

    private function automaticNationalDays(Carbon $calendarStart, Carbon $calendarEnd): Collection
    {
        $definitions = [
            ['tanggal' => '01-01', 'nama' => 'Tahun Baru Masehi', 'is_libur' => true],
            ['tanggal' => '05-01', 'nama' => 'Hari Buruh Internasional', 'is_libur' => true],
            ['tanggal' => '06-01', 'nama' => 'Hari Lahir Pancasila', 'is_libur' => true],
            ['tanggal' => '08-17', 'nama' => 'Hari Kemerdekaan Republik Indonesia', 'is_libur' => true],
            ['tanggal' => '12-25', 'nama' => 'Hari Raya Natal', 'is_libur' => true],
            ['tanggal' => '04-21', 'nama' => 'Hari Kartini', 'is_libur' => false],
            ['tanggal' => '05-02', 'nama' => 'Hari Pendidikan Nasional', 'is_libur' => false],
            ['tanggal' => '10-28', 'nama' => 'Hari Sumpah Pemuda', 'is_libur' => false],
            ['tanggal' => '11-10', 'nama' => 'Hari Pahlawan', 'is_libur' => false],
        ];

        $items = collect();
        $startYear = $calendarStart->year;
        $endYear = $calendarEnd->year;

        for ($year = $startYear; $year <= $endYear; $year++) {
            foreach ($definitions as $definition) {
                [$month, $day] = explode('-', $definition['tanggal']);
                $date = Carbon::create((int) $year, (int) $month, (int) $day, 0, 0, 0, self::INDONESIA_TIMEZONE);

                if ($date->lt($calendarStart) || $date->gt($calendarEnd)) {
                    continue;
                }

                $items->push([
                    'nama' => $definition['nama'],
                    'is_libur' => $definition['is_libur'],
                    'tanggal' => $date,
                ]);
            }
        }

        return $items->sortBy(fn (array $item) => $item['tanggal']->timestamp)->values();
    }
}
