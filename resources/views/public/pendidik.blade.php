@extends('layouts.public')
@section('title', 'Pendidik')
@section('content')
<section class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm lg:p-8">
    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Struktur Organisasi</p>
    <h1 class="mt-2 text-3xl font-bold text-[var(--color-primary)]">Struktur Jabatan SMK Adiwiyata</h1>
    <p class="mt-3 max-w-3xl text-sm text-slate-600">Susunan pejabat sekolah ditampilkan dari data manajemen guru. Informasi kepala jurusan diurutkan berdasarkan program keahlian.</p>

    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($strukturInti as $person)
            <article class="card-hover rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--color-accent)]">{{ $person->jabatan_struktural }}</p>
                <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $person->user?->name }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ $person->jurusan?->nama ?? 'Unit Sekolah' }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Data struktur inti belum diatur oleh admin.</p>
        @endforelse
    </div>

    <div class="mt-8">
        <h2 class="text-xl font-bold text-[var(--color-primary)]">Kepala Jurusan</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse($kepalaJurusans as $kaprodi)
                <article class="card-hover rounded-2xl border border-slate-200 bg-white p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">{{ $kaprodi->jurusan?->nama ?? '-' }}</p>
                    <h3 class="mt-2 text-base font-bold text-slate-900">{{ $kaprodi->user?->name }}</h3>
                    <p class="mt-1 text-sm text-slate-600">{{ $kaprodi->jabatan_struktural ?: 'Kepala Jurusan' }}</p>
                </article>
            @empty
                <p class="text-sm text-slate-500">Data kepala jurusan belum diatur.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="mt-8">
<h2 class="text-2xl font-semibold text-[var(--color-primary)]">Data Pendidik</h2>
<div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
@foreach($teachers as $teacher)
<div class="card-hover rounded-2xl bg-white p-5 shadow-sm">
    <h3 class="font-semibold">{{ $teacher->user?->name }}</h3>
    <p class="mt-1 text-sm text-slate-600">{{ $teacher->jabatan_struktural ?? 'Guru Mata Pelajaran' }}</p>
    <p class="mt-2 text-sm text-slate-600">{{ $teacher->keahlian_jurusan }}</p>
    @if($teacher->jurusan)
        <p class="mt-1 text-xs font-medium uppercase tracking-[0.08em] text-slate-500">{{ $teacher->jurusan->nama }}</p>
    @endif
</div>
@endforeach
</div>
<div class="mt-4">{{ $teachers->links() }}</div>
</section>
@endsection
