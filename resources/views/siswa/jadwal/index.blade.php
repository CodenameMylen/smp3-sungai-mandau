@extends('layouts.dashboard')
@section('title', 'Jadwal Siswa')
@section('heading', 'Jadwal & Mata Pelajaran')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 lg:grid-cols-3">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Ringkasan Semester</p>
        <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ $summaryLabel }}</p>
        <p class="mt-1 text-sm text-slate-600">Data di halaman ini: {{ $items->count() }} mapel</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Jadwal {{ $todayLabel }}</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $jadwalHariIni->count() }}</p>
        <p class="mt-1 text-sm text-slate-600">Sesi belajar hari ini</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Kata Kunci</p>
        <p class="mt-2 text-lg font-semibold text-slate-900">{{ $q !== '' ? $q : 'Tidak ada filter' }}</p>
        <p class="mt-1 text-sm text-slate-600">Cari berdasarkan kode atau nama mapel</p>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h2 class="text-lg font-bold text-[var(--color-primary)]">Jadwal Tersedia Hari Ini</h2>
    <p class="mt-1 text-sm text-slate-600">Format daftar vertikal untuk memudahkan baca jadwal per sesi.</p>
    <div class="mt-4 space-y-3">
        @forelse($jadwalHariIni as $jadwal)
            <article class="flex gap-3 rounded-xl border border-slate-200 bg-white p-4">
                <div class="mt-1 flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"></rect>
                        <path d="M16 2v4M8 2v4M3 10h18"></path>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <span class="inline-flex rounded-full bg-emerald-100 px-2 py-1 text-[11px] font-semibold uppercase tracking-wide text-emerald-700">Aktif</span>
                    <h3 class="mt-2 text-lg font-bold text-slate-900">{{ $jadwal->nama_mapel }}</h3>
                    <p class="text-sm text-slate-600">Detail: {{ $todayLabel }} | {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</p>
                    <p class="mt-1 text-sm text-slate-700">Guru: <span class="font-semibold text-slate-900">{{ $jadwal->nama_guru }}</span></p>
                    <p class="text-sm text-slate-600">Ruangan: {{ $jadwal->ruangan ?: '-' }}</p>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                Belum ada jadwal pada {{ strtolower($todayLabel) }}.
            </p>
        @endforelse
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h2 class="text-lg font-bold text-[var(--color-primary)]">Daftar Mata Pelajaran</h2>
            <p class="text-sm text-slate-600">Pilih mapel untuk melihat tugas dan detail pembelajaran.</p>
        </div>
        <form method="GET" class="grid gap-3 sm:grid-cols-3">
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
                <span class="mb-1 block text-slate-600">Kelas</span>
                <select name="kelas" class="w-full rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                    <option value="">Semua kelas</option>
                    @foreach($classLevelOptions as $classLevelOption)
                        <option value="{{ $classLevelOption }}" @selected($selectedClassLevel === $classLevelOption)>Kelas {{ $classLevelOption }}</option>
                    @endforeach
                </select>
            </label>
            <label class="text-sm">
                <span class="mb-1 block text-slate-600">Cari mapel</span>
                <input
                    type="text"
                    name="q"
                    value="{{ $q }}"
                    class="w-full rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]"
                    placeholder="Contoh: Matematika"
                >
            </label>
            <div class="sm:col-span-3 flex gap-2">
                <button type="submit" class="btn-brand rounded-xl bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Terapkan</button>
                <a href="{{ route('siswa.jadwal.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Reset</a>
            </div>
        </form>
    </div>

    <div class="mt-5 space-y-3">
        @forelse($items as $item)
            <article class="rounded-xl border border-slate-200 bg-white p-4">
                <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $item->subject?->nama ?? '-' }}</h3>
                        <p class="text-sm text-slate-600">Kode: {{ $item->subject?->kode ?? '-' }} | Semester: {{ ucfirst($item->semester) }}</p>
                        <p class="mt-1 text-sm text-slate-700">Kelas: <span class="font-semibold text-slate-900">{{ $item->kelas_label ?? ($item->schoolClass?->nama ?? '-') }}</span></p>
                        <p class="mt-1 text-sm text-slate-700">Guru Pengajar: <span class="font-semibold text-slate-900">{{ $item->teacher?->user?->name ?? '-' }}</span></p>
                        <div class="mt-2 space-y-1">
                            @forelse($item->schedules as $schedule)
                                <p class="text-xs text-slate-600">
                                    {{ $labelHari[$schedule->hari_ke] ?? '-' }} | {{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }} | {{ $schedule->ruangan ?: '-' }}
                                </p>
                            @empty
                                <p class="text-xs text-slate-500">Belum dijadwalkan</p>
                            @endforelse
                        </div>
                    </div>
                    <a href="{{ route('siswa.jadwal.show', $item) }}" class="btn-brand inline-flex items-center justify-center rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">
                        Lihat Detail
                    </a>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">
                Belum ada data jadwal yang tersedia.
            </p>
        @endforelse
    </div>

    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
