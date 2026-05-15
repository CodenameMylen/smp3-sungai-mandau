@extends('layouts.public')
@section('title', 'Program Keahlian')
@section('content')
<section class="relative overflow-hidden rounded-[2rem]">
    <img src="{{ asset('assets/home/majors-students.jpg') }}" alt="Program keahlian SMK" class="h-[280px] w-full object-cover lg:h-[360px]">
    <div class="absolute inset-0 bg-gradient-to-r from-[rgba(17,35,58,.9)] via-[rgba(17,35,58,.75)] to-[rgba(17,35,58,.35)]"></div>
    <div class="absolute inset-0 px-6 py-10 text-white lg:px-12">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--color-accent)]">Program Keahlian</p>
        <h1 class="mt-2 max-w-3xl text-3xl font-extrabold leading-tight lg:text-5xl">Pilih Bidang Keahlian Sesuai Minat dan Karier Masa Depan</h1>
        <p class="mt-3 max-w-2xl text-sm text-slate-100 lg:text-base">Klik bidang keahlian untuk melihat jurusan detail di dalamnya. Anda juga bisa menampilkan semua bidang sekaligus.</p>
    </div>
</section>

<div class="mt-6 rounded-3xl bg-white p-6 shadow-sm lg:p-8">
    <form method="GET" class="flex flex-col gap-2 sm:max-w-md">
        <label for="bidang" class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Filter Fakultas / Bidang</label>
        <select id="bidang" name="bidang" onchange="this.form.submit()" class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 focus:border-[var(--color-primary)] focus:ring-[var(--color-accent)]">
            <option value="all" {{ $selectedBidang === 'all' ? 'selected' : '' }}>Semua Bidang</option>
            @foreach($daftarBidang as $bidang)
                <option value="{{ $bidang->slug }}" {{ $selectedBidang === $bidang->slug ? 'selected' : '' }}>{{ $bidang->nama }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="mt-6 grid gap-4 xl:grid-cols-2">
@foreach($jurusans as $jurusan)
<article x-data="{ open: false }" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:shadow-lg">
    <button type="button" @click="open = !open" class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
        <div class="flex items-center gap-3">
            <img src="{{ $jurusan->image_path }}" alt="{{ $jurusan->nama }}" class="h-14 w-14 rounded-xl object-cover">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Fakultas / Bidang Keahlian</p>
                <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $jurusan->nama }}</h2>
            </div>
        </div>
        <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
            {{ $jurusan->subJurusans->count() }} Jurusan
            <svg class="h-4 w-4 transition" :class="open ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 9l6 6 6-6"></path>
            </svg>
        </span>
    </button>

    <div x-cloak x-show="open" x-transition class="border-t border-slate-200 bg-slate-50 px-5 py-4">
        <img src="{{ $jurusan->image_path }}" alt="{{ $jurusan->nama }}" class="h-44 w-full rounded-xl object-cover">
        <div class="mt-4 space-y-2">
            @foreach($jurusan->subJurusans->take(3) as $sub)
                <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700">
                    <span class="h-2 w-2 rounded-full bg-[var(--color-accent)]"></span>
                    {{ $sub->nama }}
                </div>
            @endforeach
            @if($jurusan->subJurusans->count() > 3)
                <p class="text-xs font-semibold text-slate-500">+{{ $jurusan->subJurusans->count() - 3 }} jurusan lain dapat dilihat pada halaman detail.</p>
            @endif
        </div>
        <a href="{{ route('program-keahlian.show', $jurusan->slug) }}" class="btn-brand mt-4 inline-flex items-center gap-2 rounded-lg bg-[var(--color-primary)] px-4 py-2 text-xs font-semibold uppercase tracking-[0.08em] text-white">
            Lihat Detail Lengkap
            <span aria-hidden="true">-&gt;</span>
        </a>
    </div>
</article>
@endforeach
</div>
@if($jurusans->isEmpty())
    <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-sm text-slate-500">
        Bidang yang dipilih belum memiliki data jurusan.
    </div>
@endif
<div class="mt-4">{{ $jurusans->links() }}</div>
@endsection
