@extends('layouts.public')
@section('title', 'Struktur & Tenaga Pendidik — SMP Negeri 3 Sungai Mandau')
@section('content')
@php
    $kepalaSekolah = $strukturInti->firstWhere('jabatan_struktural', 'Kepala Sekolah');
    $komite = $strukturInti->firstWhere('jabatan_struktural', 'Komite Sekolah');
    $wakils = $strukturInti->filter(fn ($p) => str_starts_with((string) $p->jabatan_struktural, 'Wakil Kepala'));
    $walis = $strukturInti->filter(fn ($p) => str_contains((string) $p->jabatan_struktural, 'Wali Kelas'));
    $stafLain = $strukturInti->reject(fn ($p) =>
        $p->id === $kepalaSekolah?->id ||
        $p->id === $komite?->id ||
        $wakils->contains('id', $p->id) ||
        $walis->contains('id', $p->id)
    )->values();
@endphp

<section class="relative overflow-hidden rounded-md border border-[#DDD8CE] bg-[#143D2B] text-[#FAF8F4]">
    <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-[#B45309]/20 blur-3xl mg-hero-orb" aria-hidden="true"></div>
    <div class="relative grid items-center lg:grid-cols-12">
        <div class="p-7 lg:col-span-7 lg:p-10">
            <p class="mg-title-in mg-title-in-d1 font-mono-meta text-[11px] font-bold uppercase tracking-[0.2em] text-[#F2EFE9]">Kecamatan Sungai Mandau • Kabupaten Siak</p>
            <h1 class="mg-title-in mg-title-in-d2 font-editorial mt-2 text-3xl lg:text-5xl">Struktur Organisasi SMP Negeri 3 Sungai Mandau</h1>
            <p class="mg-title-in mg-title-in-d3 mt-3 text-sm text-[#F2EFE9]">Tahun Pelajaran 2025 / 2026 — Susunan Pimpinan, Staf Operasional, dan Wali Kelas VII–IX.</p>
        </div>
        <div class="overflow-hidden lg:col-span-5">
            <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="mg-hero-kenburns h-56 w-full object-cover object-center lg:h-64">
        </div>
    </div>
</section>

<section class="mt-8 space-y-6">
    <p data-mg-reveal class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Level 01 — Pimpinan & Komite Sekolah</p>
    <div data-mg-stagger="90" class="grid gap-4 lg:grid-cols-12">
        @if($kepalaSekolah)
            <article data-mg-reveal class="mg-card rounded-md border-2 border-[#143D2B] bg-white p-6 lg:col-span-7">
                <p class="font-mono-meta text-[11px] font-bold uppercase text-[#B45309]">01 / Kepala Sekolah</p>
                <h2 class="mt-1 text-xl font-bold text-[#1C1917]">{{ $kepalaSekolah->user?->name }}</h2>
                <p class="font-mono-meta mt-1 text-xs text-[#78716C]">{{ $kepalaSekolah->nip ? 'NIP. '.$kepalaSekolah->nip : '-' }}</p>
            </article>
        @endif
        @if($komite)
            <article data-mg-reveal class="mg-card rounded-md border border-[#DDD8CE] bg-[#F2EFE9] p-6 lg:col-span-5">
                <p class="font-mono-meta text-[11px] font-bold uppercase text-[#143D2B]">Mitra / Komite Sekolah</p>
                <h2 class="mt-1 text-xl font-bold text-[#1C1917]">{{ $komite->user?->name }}</h2>
                <p class="mt-1 text-xs text-[#57534E]">Komite SMP Negeri 3 Sungai Mandau</p>
            </article>
        @endif
    </div>

    <p data-mg-reveal class="font-mono-meta pt-2 text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Level 02 — Wakil Kepala Sekolah</p>
    <div data-mg-stagger="70" class="grid divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-white md:grid-cols-3 md:divide-x md:divide-y-0">
        @foreach($wakils as $wakil)
            <article data-mg-reveal class="p-5 transition hover:bg-[#FAF8F4]">
                <p class="font-mono-meta text-[10px] font-bold uppercase text-[#B45309]">{{ $wakil->jabatan_struktural }}</p>
                <h3 class="mt-1.5 text-base font-bold text-[#1C1917]">{{ $wakil->user?->name }}</h3>
                <p class="font-mono-meta mt-1 text-xs text-[#78716C]">{{ $wakil->nip ? 'NIP. '.$wakil->nip : '-' }}</p>
            </article>
        @endforeach
    </div>

    <p data-mg-reveal class="font-mono-meta pt-2 text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Level 03 — Wali Kelas VII, VIII, IX & Tenaga Kependidikan</p>
    <div data-mg-stagger="70" class="grid divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-[#F2EFE9] md:grid-cols-3 md:divide-x md:divide-y-0">
        @foreach($walis as $wali)
            <article data-mg-reveal class="p-5 transition hover:bg-white">
                <p class="font-mono-meta text-[10px] font-bold uppercase text-[#143D2B]">{{ $wali->jabatan_struktural }}</p>
                <h3 class="mt-1.5 text-base font-bold text-[#1C1917]">{{ $wali->user?->name }}</h3>
                <p class="font-mono-meta mt-1 text-xs text-[#78716C]">{{ $wali->nip ? 'NIP. '.$wali->nip : '-' }}</p>
            </article>
        @endforeach
    </div>

    <div data-mg-reveal class="overflow-hidden rounded-md border border-[#DDD8CE] bg-white">
        <div class="grid bg-[#F2EFE9] px-5 py-3 font-mono-meta text-[11px] font-bold uppercase text-[#78716C] md:grid-cols-12">
            <span class="md:col-span-4">Jabatan Struktural</span>
            <span class="md:col-span-5">Nama Lengkap</span>
            <span class="md:col-span-3 md:text-right">NIP / Status</span>
        </div>
        <div data-mg-stagger="45" class="divide-y divide-[#DDD8CE]">
            @foreach($stafLain as $staf)
                <div data-mg-reveal class="grid items-center gap-2 px-5 py-3.5 transition hover:bg-[#FAF8F4] md:grid-cols-12">
                    <span class="text-xs font-semibold text-[#143D2B] md:col-span-4">{{ $staf->jabatan_struktural }}</span>
                    <span class="text-sm font-bold text-[#1C1917] md:col-span-5">{{ $staf->user?->name }}</span>
                    <span class="font-mono-meta text-xs text-[#78716C] md:col-span-3 md:text-right">{{ $staf->nip ? 'NIP. '.$staf->nip : 'Non-ASN / Staf' }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
