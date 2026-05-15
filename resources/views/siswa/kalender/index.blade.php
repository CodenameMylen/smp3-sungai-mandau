@extends('layouts.dashboard')
@section('title', 'Kalender Akademik')
@section('heading', 'Kalender Akademik')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="grid gap-5 xl:grid-cols-3">
    <div class="surface-card overflow-hidden xl:col-span-2">
        <div class="bg-gradient-to-r from-[var(--color-primary)] via-[var(--color-primary-soft)] to-[#3B5E8A] p-6 text-white">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white/80">Kalender Siswa</p>
                    <h2 class="mt-2 text-2xl font-bold">{{ $titleMonth }}</h2>
                    <p class="mt-1 text-sm text-white/90">Kelas: {{ $kelasNama ?: '-' }}</p>
                </div>
                <span class="rounded-full border border-white/30 bg-white/10 px-3 py-1 text-xs font-semibold text-white/95">
                    Waktu Indonesia
                </span>
            </div>
        </div>
        <div class="grid gap-3 border-t border-slate-200 bg-white p-4 md:grid-cols-3">
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-rose-700">Tanggal Merah Bulan Ini</p>
                <p class="mt-1 text-2xl font-bold text-rose-700">{{ $redDayCount }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600">Libur Dari Admin</p>
                <p class="mt-1 text-2xl font-bold text-[var(--color-primary)]">{{ $holidays->count() }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-600">Tanggal Nasional Otomatis</p>
                <p class="mt-1 text-2xl font-bold text-[var(--color-primary)]">{{ $automaticNationalDays->count() }}</p>
            </div>
        </div>
    </div>

    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Ringkasan Bulan Ini</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $monthScheduleCount }}</p>
        <p class="mt-1 text-sm text-slate-600">Total jadwal pelajaran dalam bulan berjalan.</p>
        <div class="mt-4 space-y-2 text-xs text-slate-600">
            <p class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>Tanggal merah / hari libur</p>
            <p class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-[var(--color-primary)]"></span>Hari dengan jadwal pelajaran</p>
            <p class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span>Hari tanpa jadwal</p>
        </div>
    </div>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-[minmax(0,1fr)_22rem]">
    <div class="surface-card overflow-hidden p-5">
        <div class="rounded-2xl border border-slate-200 bg-slate-50/80 p-3">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('siswa.kalender.index', $prevMonth) }}" class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">Bulan Sebelumnya</a>

                <form method="GET" class="flex flex-wrap items-end gap-2">
                    <label class="text-xs font-semibold text-slate-600">
                        Bulan
                        <select name="bulan" class="mt-1 rounded-lg border-slate-300 bg-white text-sm">
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ $m }}" @selected($month === $m)>{{ \Illuminate\Support\Carbon::create(null, $m, 1)->translatedFormat('F') }}</option>
                            @endfor
                        </select>
                    </label>
                    <label class="text-xs font-semibold text-slate-600">
                        Tahun
                        <input type="number" name="tahun" value="{{ $year }}" min="2000" max="2100" class="mt-1 w-24 rounded-lg border-slate-300 bg-white text-sm">
                    </label>
                    <button type="submit" class="btn-brand rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Tampilkan</button>
                </form>

                <a href="{{ route('siswa.kalender.index', $nextMonth) }}" class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:bg-slate-100">Bulan Berikutnya</a>
            </div>

            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                <span class="rounded-full bg-rose-100 px-3 py-1 font-semibold text-rose-700">Libur Nasional</span>
                <span class="rounded-full bg-rose-50 px-3 py-1 font-semibold text-rose-600">Hari Besar Nasional</span>
                <span class="rounded-full bg-rose-50 px-3 py-1 font-semibold text-rose-600">Akhir Pekan</span>
                <span class="rounded-full bg-[var(--color-primary)]/10 px-3 py-1 font-semibold text-[var(--color-primary)]">Ada Jadwal</span>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[46rem] border-separate border-spacing-1.5 text-sm">
                <thead>
                    <tr>
                        @foreach($dayLabels as $index => $dayLabel)
                            <th class="rounded-lg px-3 py-2 text-center text-base font-semibold {{ $index >= 5 ? 'bg-rose-50/70 text-rose-700' : 'bg-slate-100 text-slate-700' }}">
                                {{ $dayLabel }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($calendarWeeks as $week)
                        <tr>
                            @foreach($week as $day)
                                <td class="align-top">
                                    <div class="min-h-[10rem] rounded-2xl border p-2.5 transition
                                        {{ $day['is_current_month'] ? ($day['is_red_day'] ? 'border-rose-300 bg-white shadow-[inset_0_0_0_1px_rgba(244,63,94,0.08)]' : 'border-slate-200 bg-white hover:shadow-sm') : 'border-slate-100 bg-slate-50 text-slate-400' }}
                                        {{ $day['is_today'] ? 'ring-2 ring-[var(--color-primary)]/25' : '' }}">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-full px-2 text-sm font-bold
                                                {{ $day['is_today'] ? 'bg-[var(--color-primary)] text-white' : ($day['is_red_day'] ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-700') }}">
                                                {{ $day['date']->day }}
                                            </span>
                                            @if($day['red_day_type'] === 'libur' || $day['red_day_type'] === 'libur_nasional')
                                                <span class="rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-semibold text-rose-700">Libur</span>
                                            @elseif($day['red_day_type'] === 'hari_besar')
                                                <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-600">Hari Besar</span>
                                            @elseif($day['red_day_type'] === 'akhir_pekan')
                                                <span class="rounded-full bg-rose-50 px-2 py-0.5 text-[10px] font-semibold text-rose-600">Akhir Pekan</span>
                                            @endif
                                        </div>

                                        @if($day['red_day_name'])
                                            <p class="mt-2 text-xs font-semibold text-rose-700">{{ $day['red_day_name'] }}</p>
                                        @endif

                                        @if($day['jadwal_count'] > 0)
                                            <p class="mt-2 text-xs font-semibold text-slate-700">{{ $day['jadwal_count'] }} jadwal</p>
                                            <div class="mt-1 space-y-1.5">
                                                @foreach($day['jadwal_preview'] as $preview)
                                                    <p title="{{ $preview }}" class="truncate rounded-lg bg-slate-100 px-2 py-1 text-xs font-medium text-[var(--color-primary)]">{{ $preview }}</p>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="mt-2 text-xs italic text-slate-500">Tidak ada jadwal</p>
                                        @endif
                                    </div>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <aside class="space-y-4">
        <div class="surface-card sticky top-24 p-4">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-sm font-bold text-[var(--color-primary)]">Hari Libur & Tanggal Merah</h3>
                <span class="rounded-full bg-rose-100 px-2.5 py-1 text-[10px] font-semibold text-rose-700">
                    {{ $holidays->count() + $automaticNationalDays->count() }} item
                </span>
            </div>

            <div class="mt-3 max-h-[70vh] space-y-2 overflow-y-auto pr-1">
                @forelse($holidays as $holiday)
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5">
                        <p class="text-xs font-semibold text-rose-700">{{ $holiday->nama }}</p>
                        <p class="mt-0.5 text-[11px] text-rose-700">
                            {{ optional($holiday->tanggal_mulai)->format('d M Y') }}
                            @if($holiday->tanggal_selesai && $holiday->tanggal_selesai->ne($holiday->tanggal_mulai))
                                - {{ optional($holiday->tanggal_selesai)->format('d M Y') }}
                            @endif
                        </p>
                        <p class="mt-0.5 text-[11px] text-rose-600">Sumber: Admin Sekolah</p>
                    </div>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 px-3 py-2 text-center text-xs text-slate-500">Belum ada libur yang diinput admin.</p>
                @endforelse

                @foreach($automaticNationalDays as $item)
                    <div class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-2.5">
                        <p class="text-xs font-semibold text-rose-700">{{ $item['nama'] }}</p>
                        <p class="mt-0.5 text-[11px] text-rose-700">{{ $item['tanggal']->format('d M Y') }}</p>
                        <p class="mt-0.5 text-[11px] text-rose-600">
                            {{ $item['is_libur'] ? 'Libur Nasional' : 'Hari Besar Nasional' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </aside>
</div>
@endsection
