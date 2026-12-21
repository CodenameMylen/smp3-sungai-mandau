<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SMP Negeri 3 Sungai Mandau')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF8F4] text-[#1C1917] page-fade">
    <div id="mg-scroll-progress" class="mg-scroll-progress" aria-hidden="true"></div>
    @include('components.layout.page-loader')

    @php
        $kontakLayout = \App\Models\ContactSetting::query()->first();
        $navBidang = \App\Models\Jurusan::query()->orderBy('kode')->get(['nama', 'slug']);
    @endphp

    <div class="bg-[#0D291D] text-[#F2EFE9]">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2 font-mono-meta text-[11px] lg:px-8">
            <div class="flex flex-wrap items-center gap-4">
                <span>{{ $kontakLayout?->email ?? 'smpnegeri3sungaimandau@gmail.com' }}</span>
                <span>NPSN 10405052 • Sungai Selodang, Kec. Sungai Mandau, Kab. Siak</span>
            </div>
            @auth
                <div class="flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="font-bold text-[#FAF8F4] underline decoration-[#B45309] underline-offset-4">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="font-medium text-[#F2EFE9] hover:text-white">Keluar</button>
                    </form>
                </div>
            @else
                <span class="font-bold text-[#FAF8F4]">TAHUN PELAJARAN 2025 / 2026</span>
            @endauth
        </div>
    </div>

    <header data-mg-header class="sticky top-0 z-40 border-b border-[#DDD8CE] bg-white">
        <nav x-data="{ mobileOpen: false, aboutOpen: false, programOpen: false, layananOpen: false }" class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 lg:px-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                <img src="{{ asset('assets/logo-smpn3.svg') }}" alt="Logo SMP Negeri 3 Sungai Mandau" class="h-11 w-11 shrink-0 object-contain">
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-[#143D2B] lg:text-base">SMP Negeri 3 Sungai Mandau</span>
                    <span class="block text-[11px] text-[#78716C]">Sekolah Menengah Pertama Negeri</span>
                </div>
            </a>

            <div class="hidden items-center gap-5 text-[0.84rem] font-semibold uppercase tracking-[0.02em] text-slate-700 lg:flex">
                <a class="nav-link-public {{ request()->routeIs('home') ? 'active-link' : '' }}" href="{{ route('home') }}">HOME</a>

                <div class="group relative">
                    <a class="nav-link-public inline-flex items-center gap-1 {{ request()->routeIs('about') || request()->routeIs('ekstrakurikuler.*') || request()->routeIs('pendidik.*') ? 'active-link' : '' }}" href="{{ route('about') }}">
                        ABOUT
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9l6 6 6-6"></path>
                        </svg>
                    </a>
                    <div class="public-dropdown-panel invisible absolute left-0 top-full z-50 mt-3 w-56 rounded-xl p-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                        <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">Tentang Sekolah</a>
                        <a href="{{ route('galeri.index') }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">Galeri Sekolah</a>
                        <a href="{{ route('ekstrakurikuler.index') }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">Ekstrakurikuler</a>
                        <a href="{{ route('pendidik.index') }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">Tenaga Pendidik</a>
                    </div>
                </div>

                <a class="nav-link-public {{ request()->routeIs('berita.*') ? 'active-link' : '' }}" href="{{ route('berita.index') }}">BERITA</a>

                <div class="group relative">
                    <a class="nav-link-public inline-flex items-center gap-1 {{ request()->routeIs('program-keahlian.*') ? 'active-link' : '' }}" href="{{ route('program-keahlian.index') }}">
                        PROGRAM KEAHLIAN
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9l6 6 6-6"></path>
                        </svg>
                    </a>
                    <div class="public-dropdown-panel invisible absolute left-0 top-full z-50 mt-3 w-72 rounded-xl p-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                        <a href="{{ route('program-keahlian.index', ['bidang' => 'all']) }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">Semua Bidang</a>
                        @foreach($navBidang as $bidang)
                            <a href="{{ route('program-keahlian.index', ['bidang' => $bidang->slug]) }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">{{ $bidang->nama }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="group relative">
                    <a class="nav-link-public inline-flex items-center gap-1 {{ request()->routeIs('layanan.*') || request()->routeIs('daftar-siswa.*') ? 'active-link' : '' }}" href="{{ route('layanan.index') }}">
                        LAYANAN
                        <svg class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9l6 6 6-6"></path>
                        </svg>
                    </a>
                    <div class="public-dropdown-panel invisible absolute left-0 top-full z-50 mt-3 w-52 rounded-xl p-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100">
                        <a href="{{ route('layanan.index') }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">Layanan Sekolah</a>
                        <a href="{{ route('ppdb.ranking') }}" class="block rounded-lg px-3 py-2 text-[0.78rem] font-semibold text-slate-700 transition hover:bg-slate-100 hover:text-[var(--color-primary)]">Daftar PPDB Masuk Sekolah</a>
                    </div>
                </div>

                <a href="{{ route('ppdb.ranking') }}" class="rounded bg-[#B45309] px-3.5 py-2 text-xs font-bold text-white hover:brightness-95 transition">DAFTAR PPDB</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="rounded bg-[#143D2B] px-3.5 py-2 text-xs font-bold text-[#FAF8F4]">DASHBOARD</a>
                @else
                    <a href="{{ route('login') }}" class="rounded bg-[#143D2B] px-3.5 py-2 text-xs font-bold text-[#FAF8F4]">LOGIN SISTEM</a>
                @endauth
            </div>

            <button type="button" @click="mobileOpen = !mobileOpen" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-2 text-slate-600 lg:hidden" aria-label="Menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path x-show="!mobileOpen" d="M4 6h16M4 12h16M4 18h16"></path>
                    <path x-show="mobileOpen" d="M6 6l12 12M18 6l-12 12"></path>
                </svg>
            </button>

            <div x-cloak x-show="mobileOpen" x-transition class="absolute left-4 right-4 top-full z-50 mt-2 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl lg:hidden">
                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700">Home</a>
                <a href="{{ route('berita.index') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700">Berita</a>
                <button type="button" @click="programOpen = !programOpen" class="mt-1 flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700">
                    Program Keahlian
                    <svg class="h-4 w-4" :class="programOpen ? 'rotate-180' : ''" style="transition: transform .2s ease;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"></path>
                    </svg>
                </button>
                <div x-cloak x-show="programOpen" class="space-y-1 pl-3">
                    <a href="{{ route('program-keahlian.index', ['bidang' => 'all']) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">Semua Bidang</a>
                    @foreach($navBidang as $bidang)
                        <a href="{{ route('program-keahlian.index', ['bidang' => $bidang->slug]) }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">{{ $bidang->nama }}</a>
                    @endforeach
                </div>

                <button type="button" @click="aboutOpen = !aboutOpen" class="mt-1 flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700">
                    About
                    <svg class="h-4 w-4" :class="aboutOpen ? 'rotate-180' : ''" style="transition: transform .2s ease;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"></path>
                    </svg>
                </button>
                <div x-cloak x-show="aboutOpen" class="space-y-1 pl-3">
                    <a href="{{ route('about') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">Tentang Sekolah</a>
                    <a href="{{ route('galeri.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">Galeri Sekolah</a>
                    <a href="{{ route('ekstrakurikuler.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">Ekstrakurikuler</a>
                    <a href="{{ route('pendidik.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">Tenaga Pendidik</a>
                </div>

                <button type="button" @click="layananOpen = !layananOpen" class="mt-1 flex w-full items-center justify-between rounded-lg px-3 py-2 text-left text-sm font-semibold text-slate-700">
                    Layanan
                    <svg class="h-4 w-4" :class="layananOpen ? 'rotate-180' : ''" style="transition: transform .2s ease;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M6 9l6 6 6-6"></path>
                    </svg>
                </button>
                <div x-cloak x-show="layananOpen" class="space-y-1 pl-3">
                    <a href="{{ route('layanan.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">Layanan Sekolah</a>
                    <a href="{{ route('ppdb.ranking') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600">Daftar PPDB Masuk Sekolah</a>
                </div>

                <a href="{{ route('ppdb.ranking') }}" class="mt-2 block rounded-lg bg-[var(--color-accent)] px-3 py-2 text-center text-sm font-bold text-[var(--color-primary)]">Daftar PPDB</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="mt-2 block rounded-lg bg-[var(--color-primary)] px-3 py-2 text-center text-sm font-semibold text-white">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="mt-2 block rounded-lg bg-[var(--color-primary)] px-3 py-2 text-center text-sm font-semibold text-white">Login</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 lg:px-8">
        @yield('content')
    </main>

    <section data-mg-reveal class="mx-auto mt-10 max-w-7xl px-4 lg:px-8">
        <div class="rounded-md border border-[#DDD8CE] bg-white p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-editorial text-2xl text-[#143D2B]">Lokasi Sekolah</h3>
                    <p class="mt-1 text-sm text-[#57534E]">Sungai Selodang, Kecamatan Sungai Mandau, Kabupaten Siak, Riau 28885</p>
                </div>
                <a href="https://maps.app.goo.gl/vTtptuDWUsTw73F8A" target="_blank" rel="noopener noreferrer"
                   class="rounded border border-[#143D2B] px-4 py-2 text-xs font-bold text-[#143D2B] transition hover:bg-[#143D2B] hover:text-[#FAF8F4]">
                    Buka di Google Maps -&gt;
                </a>
            </div>
            <div class="mt-4 h-[340px] overflow-hidden rounded border border-[#DDD8CE]">
                <iframe
                    class="h-full w-full border-0"
                    src="https://maps.google.com/maps?q=0.8061,101.7216+(SMP%20Negeri%203%20Sungai%20Mandau)&hl=id&z=15&output=embed"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <footer class="mt-16 bg-[#0D291D] text-[#F2EFE9]">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 lg:grid-cols-3 lg:px-8">
            <div>
                <h3 class="text-lg font-bold text-white">SMP Negeri 3 Sungai Mandau</h3>
                <p class="mt-3 text-sm text-slate-200">Sekolah Menengah Pertama Negeri (NPSN 10405052 • Akreditasi B) di Kecamatan Sungai Mandau, Kabupaten Siak — Kurikulum Merdeka.</p>
            </div>
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-[0.12em] text-[var(--color-accent)]">Navigasi</h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('program-keahlian.index') }}">Program Keahlian</a></li>
                    <li><a href="{{ route('berita.index') }}">Berita</a></li>
                    <li><a href="{{ route('galeri.index') }}">Galeri Sekolah</a></li>
                    <li><a href="{{ route('ppdb.ranking') }}">Daftar PPDB Masuk Sekolah</a></li>
                    <li><a href="{{ route('ekstrakurikuler.index') }}">Ekstrakurikuler</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-sm font-semibold uppercase tracking-[0.12em] text-[var(--color-accent)]">Kontak</h4>
                <ul class="mt-3 space-y-2 text-sm">
                    <li>Email: {{ $kontakLayout?->email ?? 'smpnegeri3sungaimandau@gmail.com' }}</li>
                    <li>NPSN: 10405052 (Akreditasi B)</li>
                    <li>Alamat: Sungai Selodang, Kec. Sungai Mandau, Kab. Siak, Riau 28885</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-slate-300">
            (c) {{ date('Y') }} SMP Negeri 3 Sungai Mandau. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    @include('components.layout.floating-cs')
    @include('components.layout.sweetalert')
    @stack('scripts')
</body>
</html>
