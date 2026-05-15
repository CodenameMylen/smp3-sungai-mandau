@extends('layouts.dashboard')
@section('title', 'Detail Siswa')
@section('heading', 'Detail Siswa')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<div class="space-y-6">
    <section class="surface-card p-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-slate-500">Profil Siswa</p>
                <h2 class="mt-1 text-2xl font-bold text-[var(--color-primary)]">{{ $student->user?->name }}</h2>
                <p class="mt-1 text-sm text-slate-600">NIS: {{ $student->nis }}</p>
            </div>
            <a href="{{ route('guru.siswa.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Kembali ke Daftar Siswa</a>
        </div>
    </section>

    <section class="grid gap-4 lg:grid-cols-2">
        <article class="surface-card p-5">
            <h3 class="text-base font-bold text-[var(--color-primary)]">Data Akademik</h3>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Kelas</dt>
                    <dd class="font-semibold text-slate-800">{{ $student->schoolClass?->kelas_label ?? '-' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">Jurusan</dt>
                    <dd class="font-semibold text-slate-800">{{ $student->jurusan?->nama ?? '-' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <dt class="text-slate-500">Sub-Jurusan</dt>
                    <dd class="font-semibold text-slate-800">{{ $student->subJurusan?->nama ?? '-' }}</dd>
                </div>
            </dl>
        </article>

        <article class="surface-card p-5">
            <h3 class="text-base font-bold text-[var(--color-primary)]">Kontak & Alamat</h3>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">No HP Siswa</dt>
                    <dd class="font-semibold text-slate-800">{{ $student->user?->no_hp ?? '-' }}</dd>
                </div>
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-2">
                    <dt class="text-slate-500">No HP Orang Tua</dt>
                    <dd class="font-semibold text-slate-800">{{ $student->no_hp_orang_tua ?? '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">Alamat</dt>
                    <dd class="max-w-[70%] text-right font-semibold text-slate-800">{{ $student->user?->alamat ?? '-' }}</dd>
                </div>
            </dl>
        </article>
    </section>
</div>
@endsection
