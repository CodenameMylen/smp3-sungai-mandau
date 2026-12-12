@extends('layouts.public')
@section('title', 'Pendidik')
@section('content')
<section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
    <div class="relative h-64 w-full lg:h-80">
        <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="h-full w-full object-cover object-center">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/75 via-slate-900/20 to-transparent"></div>
        <div class="absolute bottom-5 left-6 right-6 text-white">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--color-accent)]">Kecamatan Sungai Mandau • Kabupaten Siak</p>
            <h1 class="mt-1 text-2xl font-bold lg:text-3xl">Struktur Organisasi SMP Negeri 3 Sungai Mandau</h1>
            <p class="mt-1 text-xs text-slate-200 lg:text-sm">Tahun Pelajaran 2025 / 2026</p>
        </div>
    </div>
    <div class="p-6 lg:p-8">
    <p class="max-w-3xl text-sm text-slate-600">Susunan pejabat, wali kelas, dan tenaga kependidikan SMP Negeri 3 Sungai Mandau.</p>

    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($strukturInti as $person)
            <article class="card-hover rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--color-accent)]">{{ $person->jabatan_struktural }}</p>
                <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $person->user?->name }}</h2>
                <p class="mt-1 text-xs font-medium text-slate-600">{{ $person->nip ? 'NIP. '.$person->nip : 'Non-ASN / Komite' }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Data struktur inti belum diatur oleh admin.</p>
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
