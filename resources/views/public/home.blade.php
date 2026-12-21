@extends('layouts.public')

@section('title', 'SMP Negeri 3 Sungai Mandau')

@section('content')
@php
    $kepalaSekolah = $strukturInti->first();
    $jumlahSiswa = \App\Models\Student::query()->count();
    $jumlahGuru = \App\Models\Teacher::query()->count();
    $jumlahKelas = \App\Models\SchoolClass::query()->count();
    $jumlahMapel = \App\Models\Subject::query()->count();
@endphp

{{-- 1. Full-Width Hero Banner with Motion Graphics --}}
<section class="relative overflow-hidden rounded-md border border-[#DDD8CE] bg-[#0D291D]">
    <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="mg-hero-kenburns h-[420px] w-full object-cover object-center lg:h-[510px]">
    <div class="absolute inset-0 bg-gradient-to-r from-[#0D291D]/95 via-[#143D2B]/78 to-[#143D2B]/28"></div>

    {{-- Ambient Editorial Motion Graphic Layer --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="mg-hero-orb absolute -right-24 -top-24 h-80 w-80 rounded-full bg-[#B45309]/25 blur-3xl"></div>
        <div class="mg-hero-orb absolute -bottom-24 right-1/4 h-72 w-72 rounded-full bg-[#2E7D57]/25 blur-3xl"></div>
        <svg class="hidden h-full w-full lg:block" viewBox="0 0 1200 510" fill="none" xmlns="http://www.w3.org/2000/svg" data-mg-parallax="0.06">
            <g transform="translate(970, 255)">
                <circle class="mg-hero-ring" r="158" stroke="#F2EFE9" stroke-opacity="0.16" stroke-width="1" stroke-dasharray="6 10"/>
                <circle class="mg-hero-ring-reverse" r="118" stroke="#D97706" stroke-opacity="0.28" stroke-width="1.2" stroke-dasharray="28 16 6 16"/>
                <circle r="76" stroke="#F2EFE9" stroke-opacity="0.12" stroke-width="1"/>
                <path class="mg-hero-spark" d="M0 -180 L6 -166 L20 -160 L6 -154 L0 -140 L-6 -154 L-20 -160 L-6 -166 Z" fill="#D97706" fill-opacity="0.65"/>
                <path class="mg-hero-spark mg-hero-spark-delay" d="M126 112 L130 120 L138 124 L130 128 L126 136 L122 128 L114 124 L122 120 Z" fill="#F2EFE9" fill-opacity="0.55"/>
                <path class="mg-hero-spark mg-hero-spark-slow" d="M-138 88 L-134 95 L-127 99 L-134 103 L-138 110 L-142 103 L-149 99 L-142 95 Z" fill="#D97706" fill-opacity="0.5"/>
            </g>
            <path d="M0 452 Q 260 402 560 448 T 1200 420" stroke="#F2EFE9" stroke-opacity="0.09" stroke-width="1.2"/>
            <path d="M0 472 Q 300 432 620 468 T 1200 444" stroke="#D97706" stroke-opacity="0.18" stroke-width="1"/>
        </svg>
    </div>

    <div class="absolute inset-0 flex items-center px-6 lg:px-14">
        <div class="max-w-2xl text-[#FAF8F4]">
            <p class="mg-title-in mg-title-in-d1 inline-flex items-center gap-2 rounded-full border border-[#F2EFE9]/25 bg-[#0D291D]/55 px-3 py-1 font-mono-meta text-[11px] font-bold uppercase tracking-[0.18em] text-[#F2EFE9] backdrop-blur-sm">
                <span class="inline-block h-1.5 w-1.5 rounded-full bg-[#D97706] pulse-ring"></span>
                NPSN 10405052 • Akreditasi B • Kurikulum Merdeka
            </p>
            <h1 class="mg-title-in mg-title-in-d2 font-editorial mt-4 text-4xl leading-[1.06] lg:text-6xl">SMP Negeri 3 Sungai Mandau</h1>
            <p class="mg-title-in mg-title-in-d3 mt-4 text-sm leading-relaxed text-[#F2EFE9] lg:text-base">
                Membentuk peserta didik yang berakhlak mulia, berprestasi, dan berkarakter di Kecamatan Sungai Mandau, Kabupaten Siak.
            </p>
            <div class="mg-title-in mg-title-in-d4 mt-7 flex flex-wrap gap-3">
                <a href="{{ route('pendaftar.daftar-siswa.create') }}" class="mg-btn-shine rounded bg-[#B45309] px-5 py-3 text-sm font-bold text-white transition hover:brightness-105">
                    Daftar PPDB 2025/2026
                </a>
                <a href="{{ route('pendidik.index') }}" class="mg-btn-shine rounded border border-[#F2EFE9]/70 px-5 py-3 text-sm font-semibold text-[#FAF8F4] backdrop-blur-sm transition hover:bg-white/15">
                    Profil & Struktur Sekolah
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Ambient Editorial Marquee Strip --}}
<div class="mt-4 overflow-hidden rounded-md border border-[#DDD8CE] bg-[#0D291D] py-2.5 text-[#F2EFE9]" aria-label="Identitas Sekolah">
    <div class="mg-marquee">
        <div class="mg-marquee-track font-mono-meta text-[11px] font-medium uppercase tracking-[0.16em]">
            <span class="inline-flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>NPSN 10405052</span>
            <span class="inline-flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Akreditasi B</span>
            <span class="inline-flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Kurikulum SMP Merdeka</span>
            <span class="inline-flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Sungai Selodang, Kab. Siak</span>
            <span class="inline-flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>PPDB Tahun Pelajaran 2025 / 2026</span>
            <span class="inline-flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Profil Pelajar Pancasila</span>
            {{-- Duplicate set for seamless loop --}}
            <span class="inline-flex items-center gap-3" aria-hidden="true"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>NPSN 10405052</span>
            <span class="inline-flex items-center gap-3" aria-hidden="true"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Akreditasi B</span>
            <span class="inline-flex items-center gap-3" aria-hidden="true"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Kurikulum SMP Merdeka</span>
            <span class="inline-flex items-center gap-3" aria-hidden="true"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Sungai Selodang, Kab. Siak</span>
            <span class="inline-flex items-center gap-3" aria-hidden="true"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>PPDB Tahun Pelajaran 2025 / 2026</span>
            <span class="inline-flex items-center gap-3" aria-hidden="true"><span class="h-1.5 w-1.5 rounded-full bg-[#D97706]"></span>Profil Pelajar Pancasila</span>
        </div>
    </div>
</div>

{{-- 2. Sambutan Kepala Sekolah --}}
<section data-mg-reveal class="mg-card mt-8 rounded-md border border-[#DDD8CE] bg-white p-6 lg:p-8">
    <div class="grid items-center gap-6 lg:grid-cols-12">
        <div class="rounded-md bg-[#143D2B] p-6 text-[#FAF8F4] lg:col-span-4">
            <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.18em] text-[#F2EFE9]">Kepala Sekolah</p>
            <h2 class="font-editorial mt-2 text-3xl">{{ $kepalaSekolah?->user?->name ?? 'Hasmita, S.Pd.' }}</h2>
            <p class="font-mono-meta mt-2 text-xs text-[#F2EFE9]">
                {{ $kepalaSekolah?->nip ? 'NIP. '.$kepalaSekolah->nip : 'NIP. 197603292002122004' }}
            </p>
        </div>
        <div class="lg:col-span-8">
            <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Sambutan Kepala Sekolah</p>
            <h3 class="font-editorial mt-2 text-3xl text-[#1C1917]">Komitmen Mutu Pendidikan SMP Negeri 3 Sungai Mandau</h3>
            <p class="mt-3 text-sm leading-relaxed text-[#57534E]">
                "Assalamu'alaikum Wr. Wb. Portal resmi ini hadir sebagai jembatan informasi antara sekolah, peserta didik Kelas VII–IX, orang tua, dan masyarakat Kecamatan Sungai Mandau dalam mendukung transparansi akademik serta kegiatan sekolah tahun pelajaran 2025/2026."
            </p>
        </div>
    </div>
</section>

{{-- 3. Bar Statistik Sekolah --}}
<section data-mg-stagger="90" class="mt-8 grid divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-[#F2EFE9] sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4">
    <div data-mg-reveal class="mg-stat-item p-5">
        <p class="font-mono-meta text-2xl font-bold text-[#143D2B]" data-mg-counter="{{ $jumlahSiswa }}">{{ $jumlahSiswa }}</p>
        <p class="mt-1 text-xs font-semibold text-[#57534E]">Peserta Didik Aktif (VII–IX)</p>
    </div>
    <div data-mg-reveal class="mg-stat-item p-5">
        <p class="font-mono-meta text-2xl font-bold text-[#143D2B]" data-mg-counter="{{ $jumlahGuru }}">{{ $jumlahGuru }}</p>
        <p class="mt-1 text-xs font-semibold text-[#57534E]">Dewan Guru & Tenaga Kependidikan</p>
    </div>
    <div data-mg-reveal class="mg-stat-item p-5">
        <p class="font-mono-meta text-2xl font-bold text-[#143D2B]" data-mg-counter="{{ $jumlahKelas }}">{{ $jumlahKelas }}</p>
        <p class="mt-1 text-xs font-semibold text-[#57534E]">Rombongan Belajar (VII, VIII, IX)</p>
    </div>
    <div data-mg-reveal class="mg-stat-item p-5">
        <p class="font-mono-meta text-2xl font-bold text-[#143D2B]" data-mg-counter="{{ $jumlahMapel }}">{{ $jumlahMapel }}</p>
        <p class="mt-1 text-xs font-semibold text-[#57534E]">Mata Pelajaran Kurikulum Merdeka</p>
    </div>
</section>

{{-- 4. Berita Terkini & Ekstrakurikuler --}}
<section class="mt-12 grid gap-8 lg:grid-cols-12">
    <div data-mg-reveal="left" class="lg:col-span-7">
        <div class="mb-4 flex items-end justify-between">
            <div>
                <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Berita & Pengumuman</p>
                <h2 class="font-editorial mt-1 text-3xl text-[#1C1917]">Kabar SMP Negeri 3 Sungai Mandau</h2>
            </div>
            <a href="{{ route('berita.index') }}" class="text-xs font-bold text-[#143D2B] hover:underline">Semua Berita -&gt;</a>
        </div>
        <div data-mg-stagger="75" class="divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-white">
            @forelse($berita->take(3) as $item)
                <article data-mg-reveal class="p-5 transition hover:bg-[#FAF8F4]">
                    <p class="font-mono-meta text-[11px] font-bold text-[#B45309]">{{ optional($item->published_at ?? $item->created_at)->format('d M Y') }}</p>
                    <h3 class="mt-1 text-base font-bold text-[#1C1917]">
                        <a href="{{ route('berita.show', $item->slug) }}" class="transition hover:text-[#143D2B]">{{ $item->judul }}</a>
                    </h3>
                    <p class="mt-1.5 text-sm text-[#57534E]">{{ \Illuminate\Support\Str::limit($item->ringkasan ?: $item->konten, 130) }}</p>
                </article>
            @empty
                <p class="p-5 text-sm text-[#78716C]">Belum ada berita.</p>
            @endforelse
        </div>
    </div>

    <div data-mg-reveal="right" class="lg:col-span-5">
        <div class="mb-4 flex items-end justify-between">
            <div>
                <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Kesiswaan</p>
                <h2 class="font-editorial mt-1 text-3xl text-[#1C1917]">Wadah Bakat Siswa</h2>
            </div>
            <a href="{{ route('ekstrakurikuler.index') }}" class="text-xs font-bold text-[#143D2B] hover:underline">Lihat Semua -&gt;</a>
        </div>
        <div data-mg-stagger="65" class="divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-white">
            @forelse($ekskuls->take(4) as $ekskul)
                <div data-mg-reveal class="p-4 transition hover:bg-[#FAF8F4]">
                    <h3 class="text-sm font-bold text-[#143D2B]">{{ $ekskul->nama }}</h3>
                    <p class="mt-0.5 text-xs text-[#78716C]">Pembina: {{ $ekskul->pembina ?? 'Guru Pembina' }}</p>
                </div>
            @empty
                <p class="p-4 text-sm text-[#78716C]">Data ekstrakurikuler belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- 5. Struktur Organisasi Inti --}}
<section data-mg-reveal class="mt-12 border-t border-[#DDD8CE] pt-10">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Struktur Organisasi • 2025 / 2026</p>
            <h2 class="font-editorial mt-1 text-3xl text-[#1C1917]">Pimpinan & Wali Kelas</h2>
        </div>
        <a href="{{ route('pendidik.index') }}" class="text-xs font-bold text-[#143D2B] hover:underline">Lihat 15 Personel Lengkap -&gt;</a>
    </div>
    <div data-mg-stagger="50" class="divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-white">
        @forelse($strukturInti as $person)
            <div data-mg-reveal class="grid items-center gap-2 px-5 py-3.5 transition hover:bg-[#FAF8F4] md:grid-cols-12">
                <p class="text-xs font-semibold text-[#143D2B] md:col-span-4">{{ $person->jabatan_struktural }}</p>
                <p class="text-sm font-bold text-[#1C1917] md:col-span-5">{{ $person->user?->name }}</p>
                <p class="font-mono-meta text-xs text-[#78716C] md:col-span-3 md:text-right">
                    {{ $person->nip ? 'NIP. '.$person->nip : 'Non-ASN / Komite' }}
                </p>
            </div>
        @empty
            <p class="p-5 text-sm text-[#78716C]">Struktur inti belum diatur.</p>
        @endforelse
    </div>
</section>

{{-- 6. Galeri Sekolah --}}
@php
    $galeriPreview = [];
    $galeriPath = public_path('assets/galeri');
    if (is_dir($galeriPath)) {
        $files = glob($galeriPath.'/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE) ?: [];
        natsort($files);
        foreach (array_slice($files, 0, 8) as $file) {
            $galeriPreview[] = 'assets/galeri/'.basename($file);
        }
    }
@endphp
@if(count($galeriPreview) > 0)
<section data-mg-reveal class="mt-12 border-t border-[#DDD8CE] pt-10">
    <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Dokumentasi Sekolah</p>
            <h2 class="font-editorial mt-1 text-3xl text-[#1C1917]">Galeri Kegiatan SMP Negeri 3 Sungai Mandau</h2>
        </div>
        <a href="{{ route('galeri.index') }}" class="text-xs font-bold text-[#143D2B] hover:underline">Lihat Semua Galeri -&gt;</a>
    </div>
    <div data-mg-stagger="60" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($galeriPreview as $idx => $foto)
            <a href="{{ route('galeri.index') }}" data-mg-reveal="scale" class="mg-card mg-gallery-card group overflow-hidden rounded-md border border-[#DDD8CE] bg-white">
                <div class="aspect-[4/3] overflow-hidden bg-[#F2EFE9]">
                    <img src="{{ asset($foto) }}" alt="Galeri SMP Negeri 3 Sungai Mandau {{ $idx + 1 }}" loading="lazy" class="h-full w-full object-cover">
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection
