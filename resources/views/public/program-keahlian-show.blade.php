@extends('layouts.public')
@section('title', $jurusan->nama)
@section('content')
<section class="overflow-hidden rounded-3xl bg-white shadow-sm">
    <img src="{{ $jurusan->image_path }}" alt="{{ $jurusan->nama }}" class="h-[280px] w-full object-cover lg:h-[420px]">
    <div class="p-6 lg:p-10">
        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Detail Program Keahlian</p>
        <h1 class="mt-2 text-3xl font-extrabold text-[var(--color-primary)] lg:text-4xl">{{ $jurusan->nama }}</h1>
        <p class="mt-4 text-sm text-slate-700">{{ $detail?->deskripsi_singkat ?? 'Informasi detail jurusan akan diperbarui oleh tim sekolah.' }}</p>

        <div class="mt-8 grid gap-5 lg:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 p-5">
                <h2 class="text-lg font-bold text-[var(--color-primary)]">Program Pembelajaran</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-700">
                    @foreach(($detail?->program_pembelajaran ?? []) as $item)
                        <li>• {{ $item }}</li>
                    @endforeach
                </ul>
            </article>
            <article class="rounded-2xl border border-slate-200 p-5">
                <h2 class="text-lg font-bold text-[var(--color-primary)]">Tempat Magang</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-700">
                    @foreach(($detail?->tempat_magang ?? []) as $item)
                        <li>• {{ $item }}</li>
                    @endforeach
                </ul>
            </article>
            <article class="rounded-2xl border border-slate-200 p-5">
                <h2 class="text-lg font-bold text-[var(--color-primary)]">Prospek Kerja</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-700">
                    @foreach(($detail?->prospek_karier ?? []) as $item)
                        <li>• {{ $item }}</li>
                    @endforeach
                </ul>
            </article>
            <article class="rounded-2xl border border-slate-200 p-5">
                <h2 class="text-lg font-bold text-[var(--color-primary)]">Sertifikasi & Fasilitas</h2>
                <div class="mt-3">
                    <p class="text-sm font-semibold text-slate-800">Sertifikasi Kompetensi:</p>
                    <ul class="mt-2 space-y-1 text-sm text-slate-700">
                        @foreach(($detail?->sertifikasi_kompetensi ?? []) as $item)
                            <li>• {{ $item }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-4 text-sm font-semibold text-slate-800">Fasilitas Jurusan:</p>
                    <ul class="mt-2 space-y-1 text-sm text-slate-700">
                        @foreach(($detail?->fasilitas ?? []) as $item)
                            <li>• {{ $item }}</li>
                        @endforeach
                    </ul>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="mt-8 rounded-3xl bg-white p-6 shadow-sm lg:p-10">
    <div class="flex items-end justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Guru Pengajar</p>
            <h2 class="text-3xl font-extrabold text-[var(--color-primary)]">Tim Guru Jurusan {{ $jurusan->nama }}</h2>
        </div>
        <a href="{{ route('pendidik.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat Semua Guru</a>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($teachers as $teacher)
            <article class="rounded-2xl border border-slate-200 p-5">
                <h3 class="text-lg font-bold text-slate-900">{{ $teacher->user?->name }}</h3>
                <p class="mt-2 text-sm text-slate-600">Keahlian: {{ $teacher->keahlian_jurusan }}</p>
                <p class="text-sm text-slate-600">NIG: {{ $teacher->nig }}</p>
                <p class="text-sm text-slate-600">Email: {{ $teacher->user?->email }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada data guru jurusan ini.</p>
        @endforelse
    </div>
</section>

<section class="mt-8 rounded-3xl bg-white p-6 shadow-sm lg:p-10">
    <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Kompetensi Keahlian</p>
    <h2 class="mt-2 text-2xl font-extrabold text-[var(--color-primary)]">Sub-Jurusan</h2>
    <div class="mt-4 flex flex-wrap gap-2">
        @foreach($jurusan->subJurusans as $sub)
            <span class="major-pill">{{ $sub->nama }}</span>
        @endforeach
    </div>
</section>
@endsection
