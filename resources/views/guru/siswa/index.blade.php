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

    <section class="surface-card p-5">
        <form method="GET" class="grid gap-3 lg:grid-cols-[280px_1fr_auto_auto]">
            <select name="kelas_id" class="rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                <option value="0">Semua kelas yang diampu</option>
                @foreach($classOptions as $class)
                    <option value="{{ $class->id }}" @selected($selectedClassId === (int) $class->id)>
                        {{ $class->kelas_label }} | {{ ucfirst($class->semester) }} {{ $class->tahun_ajaran }}
                    </option>
                @endforeach
            </select>
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama siswa, NIS, atau nama kelas"
                class="rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]"
            >
            <button class="btn-brand rounded-xl bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Terapkan</button>
            <a href="{{ route('guru.siswa.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-center text-sm font-semibold text-slate-700">Reset</a>
        </form>
    </section>

    @if($totalKelas === 0)
        <section class="surface-card p-6">
            <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-700">
                Anda belum memiliki kelas yang diampu. Silakan minta admin melakukan assign mapel-kelas terlebih dahulu.
            </p>
        </section>
    @else
        <section class="surface-card p-5">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3 class="text-lg font-bold text-[var(--color-primary)]">Daftar Siswa</h3>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $items->total() }} siswa</span>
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
@endsection
