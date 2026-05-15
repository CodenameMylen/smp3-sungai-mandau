@extends('layouts.dashboard')
@section('title', 'Jadwal Mengajar')
@section('heading', 'Jadwal Mengajar')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 lg:grid-cols-3">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Kelas Mapel</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $items->total() }}</p>
        <p class="mt-1 text-sm text-slate-600">Kelas dan mapel yang diajar</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Jadwal {{ $todayLabel }}</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $jadwalHariIni->count() }}</p>
        <p class="mt-1 text-sm text-slate-600">Sesi mengajar hari ini</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Pencarian</p>
        <p class="mt-2 text-lg font-semibold text-slate-900">{{ $q !== '' ? $q : 'Tanpa filter' }}</p>
        <p class="mt-1 text-sm text-slate-600">Cari mapel atau nama kelas</p>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h2 class="text-lg font-bold text-[var(--color-primary)]">Jadwal Tersedia Hari Ini</h2>
    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="pb-3">Jam</th>
                    <th class="pb-3">Mata Pelajaran</th>
                    <th class="pb-3">Kelas</th>
                    <th class="pb-3">Ruangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalHariIni as $jadwal)
                    <tr class="border-t border-slate-200">
                        <td class="py-3 font-medium text-slate-900">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                        <td class="py-3 text-slate-700">{{ $jadwal->nama_mapel }}</td>
                        <td class="py-3 text-slate-700">{{ $jadwal->kelas_label }}</td>
                        <td class="py-3 text-slate-700">{{ $jadwal->ruangan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-slate-500">Belum ada jadwal pada {{ strtolower($todayLabel) }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h2 class="text-lg font-bold text-[var(--color-primary)]">Daftar Jadwal & Absensi</h2>
            <p class="text-sm text-slate-600">Pilih detail kelas untuk mengelola absensi, tugas, dan penilaian.</p>
        </div>
        <form method="GET" class="grid gap-3 sm:grid-cols-2 lg:w-auto">
            <label class="text-sm">
                <span class="mb-1 block text-slate-600">Semester</span>
                <select name="semester" class="w-full rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                    <option value="">Semua semester</option>
                    @foreach($semesterOptions as $semesterOption)
                        <option value="{{ $semesterOption }}" @selected($selectedSemester === $semesterOption)>{{ ucfirst($semesterOption) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm">
                <span class="mb-1 block text-slate-600">Cari mapel/kelas</span>
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]"
                    placeholder="Contoh: PPLG atau X PPLG 1"
                >
            </label>
            <input type="hidden" name="view" value="{{ $viewMode }}">
            <div class="sm:col-span-2 flex gap-2">
                <button type="submit" class="btn-brand rounded-xl bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Terapkan</button>
                <a href="{{ route('guru.jadwal.index', ['view' => $viewMode]) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-2">
        <span class="text-sm text-slate-600">Tampilan:</span>
        <a
            href="{{ route('guru.jadwal.index', array_filter(['semester' => $selectedSemester, 'q' => $q, 'view' => 'list'])) }}"
            class="rounded-lg px-3 py-1.5 text-sm font-semibold {{ $viewMode === 'list' ? 'bg-[var(--color-primary)] text-white' : 'border border-slate-300 text-slate-700' }}"
        >
            List
        </a>
        <a
            href="{{ route('guru.jadwal.index', array_filter(['semester' => $selectedSemester, 'q' => $q, 'view' => 'grid'])) }}"
            class="rounded-lg px-3 py-1.5 text-sm font-semibold {{ $viewMode === 'grid' ? 'bg-[var(--color-primary)] text-white' : 'border border-slate-300 text-slate-700' }}"
        >
            Grid 2 Kolom
        </a>
    </div>

    @if($viewMode === 'grid')
        <div class="mt-5 grid gap-4 xl:grid-cols-2">
            @forelse($items as $item)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-base font-bold text-slate-900">{{ $item->subject?->nama ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ $item->subject?->kode ?? '-' }}</p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ ucfirst($item->semester) }}</span>
                    </div>
                    <p class="mt-2 text-sm text-slate-700">Kelas: <span class="font-semibold">{{ $item->kelas_label }}</span></p>
                    <p class="mt-1 text-sm text-slate-700">Jumlah siswa: <span class="font-semibold">{{ (int) $item->students_count }}</span></p>
                    <p class="mt-1 text-sm text-slate-700">Total tugas: <span class="font-semibold">{{ $item->tasks_count }}</span></p>

                    <div class="mt-3 space-y-1 rounded-xl bg-slate-50 p-3">
                        @forelse($item->schedules as $schedule)
                            <p class="text-xs text-slate-600">
                                {{ $labelHari[$schedule->hari_ke] ?? '-' }},
                                {{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }}
                            </p>
                        @empty
                            <p class="text-xs text-slate-500">Belum dijadwalkan</p>
                        @endforelse
                    </div>

                    <div class="mt-4 flex justify-end">
                        <a href="{{ route('guru.jadwal.show', $item) }}" class="btn-brand inline-flex items-center rounded-lg bg-[var(--color-primary)] px-3 py-2 text-xs font-semibold text-white">
                            Detail Kelas
                        </a>
                    </div>
                </div>
            @empty
                <p class="xl:col-span-2 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">Belum ada jadwal mengajar yang tersedia.</p>
            @endforelse
        </div>
    @else
        <div class="mt-5 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500">
                        <th class="pb-3">Mata Pelajaran</th>
                        <th class="pb-3">Kelas</th>
                        <th class="pb-3">Semester</th>
                        <th class="pb-3">Jadwal</th>
                        <th class="pb-3">Siswa</th>
                        <th class="pb-3">Tugas</th>
                        <th class="pb-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr class="border-t border-slate-200">
                            <td class="py-3">
                                <p class="font-semibold text-slate-900">{{ $item->subject?->nama ?? '-' }}</p>
                                <p class="text-xs text-slate-500">{{ $item->subject?->kode ?? '-' }}</p>
                            </td>
                            <td class="py-3 text-slate-700">{{ $item->kelas_label }}</td>
                            <td class="py-3 text-slate-700">{{ ucfirst($item->semester) }}</td>
                            <td class="py-3">
                                @if($item->schedules->isNotEmpty())
                                    @foreach($item->schedules as $schedule)
                                        <div class="text-xs text-slate-600">
                                            {{ $labelHari[$schedule->hari_ke] ?? '-' }}, {{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }}
                                        </div>
                                    @endforeach
                                @else
                                    <span class="text-xs text-slate-500">Belum dijadwalkan</span>
                                @endif
                            </td>
                            <td class="py-3 text-slate-700">{{ (int) $item->students_count }}</td>
                            <td class="py-3 text-slate-700">{{ $item->tasks_count }}</td>
                            <td class="py-3 text-right">
                                <a href="{{ route('guru.jadwal.show', $item) }}" class="btn-brand inline-flex items-center rounded-lg bg-[var(--color-primary)] px-3 py-2 text-xs font-semibold text-white">
                                    Detail Kelas
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-slate-500">Belum ada jadwal mengajar yang tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
