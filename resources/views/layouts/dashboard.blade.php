<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard SMPN 3 Sungai Mandau')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..700;1,9..40,400..700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="bg-[#FAF8F4] text-[#1C1917] page-fade"
>
    <div id="mg-scroll-progress" class="mg-scroll-progress" aria-hidden="true"></div>
    @include('components.layout.page-loader')
    <div class="min-h-screen">
        <aside
            class="sidebar-panel fixed inset-y-0 left-0 z-40 hidden h-screen w-72 flex-col border-r border-white/10 lg:flex"
        >
            <div class="flex h-16 items-center justify-between border-b border-white/10 px-4">
                <a href="/" class="flex items-center gap-3 overflow-hidden">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded bg-[#B45309] font-mono-meta text-xs font-bold text-white">S3</span>
                    <span class="text-sm font-bold text-[#FAF8F4]">SMPN 3 Sungai Mandau</span>
                </a>
            </div>
            <nav class="sidebar-nav space-y-1.5 overflow-y-auto p-4 text-sm">
                @yield('sidebar')
            </nav>
            <div class="mt-auto border-t border-white/10 p-4 text-xs text-white/70">
                Sistem Informasi Akademik
            </div>
        </aside>

        <div class="flex min-h-screen flex-col lg:pl-72">
            <header class="glass-topbar sticky top-0 z-30 border-b border-slate-200 px-4 py-3 lg:px-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <h1 class="text-lg font-semibold text-[var(--color-primary)]">@yield('heading', 'Dashboard')</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <button type="button" class="relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 transition hover:text-[var(--color-primary)]" aria-label="Notifikasi">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5"></path>
                                <path d="M10 17a2 2 0 0 0 4 0"></path>
                            </svg>
                        </button>
                        <span class="hidden text-sm text-slate-500 md:inline">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-brand rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:border-slate-300 hover:text-[var(--color-primary)]">Keluar</button>
                        </form>
                    </div>
                </div>
            </header>
            <main class="flex-1 animate-fade-up p-4 lg:p-8">
                @yield('content')
            </main>
            <footer class="border-t border-slate-200 bg-white/70 px-4 py-4 text-center text-sm text-slate-500 lg:px-8">
                (c) {{ date('Y') }} SMP Negeri 3 Sungai Mandau. Seluruh hak cipta dilindungi.
            </footer>
        </div>
    </div>

    @include('components.layout.floating-cs')
    @include('components.layout.sweetalert')
    <script>
        document.querySelectorAll('.sidebar-nav a').forEach(function(link) {
            if (link.href === window.location.href) {
                link.classList.add('active');
                link.setAttribute('aria-current', 'page');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
