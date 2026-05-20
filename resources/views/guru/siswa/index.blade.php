@extends('layouts.dashboard')
@section('title', 'Daftar Siswa')
@section('heading', 'Daftar Siswa')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<div class="space-y-6">
    <section class="surface-card p-5">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Manajemen Siswa</p>
                <h2 class="mt-1 text-2xl font-bold text-[var(--color-primary)]">Siswa Kelas yang Anda Ampu</h2>
                <p class="mt-2 text-sm text-slate-600">Fungsi halaman ini untuk melihat daftar siswa per kelas yang Anda ajar, mencari siswa, lalu membuka detail profil siswa.</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <article class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Kelas</p>
                    <p class="mt-1 text-xl font-bold text-[var(--color-primary)]">{{ $totalKelas }}</p>
                </article>
                <article class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Siswa</p>
                    <p class="mt-1 text-xl font-bold text-[var(--color-primary)]">{{ $totalSiswa }}</p>
                </article>
            </div>
        </div>
    </section>

    @if(null === $selectedClass)
        @if($totalKelas === 0)
            <section class="surface-card p-6">
                <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-700">
                    Anda belum memiliki kelas yang diampu. Silakan minta admin melakukan assign mapel-kelas terlebih dahulu.
                </p>
            </section>
        @else
            <section class="surface-card p-5">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-[var(--color-primary)]">Pilih Kelas yang Anda Ampu</h3>
                    <p class="text-sm text-slate-500">Pilih salah satu kelas di bawah ini untuk melihat daftar siswanya.</p>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($classOptions as $class)
                        <a href="{{ route('guru.siswa.index', ['kelas_id' => $class->id]) }}" class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/50 p-5 transition-all duration-300 hover:border-[var(--color-primary)] hover:bg-white hover:shadow-lg hover:-translate-y-1">
                            <div>
                                <div class="flex items-start justify-between">
                                    <span class="rounded-lg bg-[var(--color-primary)]/10 px-2.5 py-1 text-xs font-semibold text-[var(--color-primary)]">
                                        {{ ucfirst($class->semester) }}
                                    </span>
                                    <svg class="h-5 w-5 text-slate-400 transition-transform duration-300 group-hover:translate-x-1 group-hover:text-[var(--color-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-lg font-bold text-slate-900 group-hover:text-[var(--color-primary)]">
                                    {{ $class->kelas_label }}
                                </h3>
                                <p class="mt-2 text-xs text-slate-500">
                                    Tahun Ajaran: {{ $class->tahun_ajaran }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    @else
        <section class="surface-card p-5">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('guru.siswa.index') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition-all hover:bg-slate-50 hover:text-slate-900">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Daftar Siswa</span>
                        <h2 class="text-xl font-bold text-slate-900">{{ $selectedClass->kelas_label }} (Semester {{ ucfirst($selectedClass->semester) }} {{ $selectedClass->tahun_ajaran }})</h2>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <form method="GET" class="flex gap-2">
                        <input type="hidden" name="kelas_id" value="{{ $selectedClassId }}">
                        <input
                            type="text"
                            name="q"
                            value="{{ $q }}"
                            placeholder="Cari nama siswa atau NIS"
                            class="rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]"
                        >
                        <button class="btn-brand rounded-xl bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Cari</button>
                        @if($q !== '')
                            <a href="{{ route('guru.siswa.index', ['kelas_id' => $selectedClassId]) }}" class="rounded-xl border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700">Reset</a>
                        @endif
                    </form>
                    <a href="{{ route('guru.siswa.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700 bg-white shadow-sm hover:bg-slate-50">Kembali</a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">NIS</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Nama Siswa</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Kelas</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">Jurusan</th>
                            <th class="px-4 py-3 text-left font-semibold text-slate-600">No HP</th>
                            <th class="px-4 py-3 text-right font-semibold text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($items as $item)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-4 py-3 font-medium text-slate-700">{{ $item->nis }}</td>
                                <td class="px-4 py-3 text-slate-900">{{ $item->user?->name }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $item->schoolClass?->kelas_label ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $item->jurusan?->nama ?? '-' }}</td>
                                <td class="px-4 py-3 text-slate-700">{{ $item->user?->no_hp ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('guru.siswa.show', $item) }}" class="btn-brand inline-flex rounded-lg bg-[var(--color-primary)] px-3 py-2 text-xs font-semibold text-white">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data siswa sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $items->links() }}</div>
        </section>
    @endif
</div>
</div>
@endsection
