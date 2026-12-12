@extends('layouts.dashboard')
@section('title', 'Dashboard Guru')
@section('heading', 'Dashboard Guru')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="grid items-center md:grid-cols-12">
        <div class="md:col-span-5">
            <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="h-48 w-full object-cover object-center md:h-52">
        </div>
        <div class="p-5 md:col-span-7">
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--color-accent)]">Dewan Guru & Staf</p>
            <h2 class="mt-1 text-xl font-bold text-[var(--color-primary)]">SMP Negeri 3 Sungai Mandau</h2>
            <p class="mt-2 text-sm text-slate-600">Selamat bertugas, {{ auth()->user()->name }}. Tahun Pelajaran 2025 / 2026 — Kecamatan Sungai Mandau, Kabupaten Siak.</p>
        </div>
    </div>
</div>
<div class="grid gap-4 md:grid-cols-3">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Jadwal Hari Ini</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $jadwalHariIni->count() }}</p>
        <p class="mt-1 text-sm text-slate-600">Sesi mengajar aktif hari ini</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Kelas Diajar</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $kelasDiajar }}</p>
        <p class="mt-1 text-sm text-slate-600">Total kelas mapel yang diampu</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Sesi Absensi Aktif</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $sesiAbsensiAktif }}</p>
        <p class="mt-1 text-sm text-slate-600">Sesi absensi yang sedang dibuka</p>
    </div>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-3">
    <div class="surface-card p-5 lg:col-span-2">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-[var(--color-primary)]">Jadwal Tersedia Hari Ini</h2>
            <a href="{{ route('guru.jadwal.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat Semua</a>
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500">
                        <th class="pb-3">Jam</th>
                        <th class="pb-3">Mapel</th>
                        <th class="pb-3">Kelas</th>
                        <th class="pb-3">Ruangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwalHariIni as $jadwal)
                        <tr class="border-t border-slate-200">
                            <td class="py-3 font-medium text-slate-900">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                            <td class="py-3 text-slate-700">{{ $jadwal->nama_mapel }}</td>
                            <td class="py-3 text-slate-700">{{ $jadwal->nama_kelas }}</td>
                            <td class="py-3 text-slate-700">{{ $jadwal->ruangan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-500">Belum ada jadwal mengajar hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="surface-card p-5">
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Ringkasan Tugas</h2>
        <p class="mt-3 text-sm text-slate-600">Total tugas aktif yang belum melewati deadline dan dikelola dari Detail Kelas.</p>
        <p class="mt-4 text-3xl font-bold text-[var(--color-primary)]">{{ $tugasAktif }}</p>
        <a href="{{ route('guru.jadwal.index') }}" class="btn-brand mt-5 inline-flex w-full justify-center rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">
            Kelola di Detail Kelas
        </a>
    </div>
</div>
@endsection
