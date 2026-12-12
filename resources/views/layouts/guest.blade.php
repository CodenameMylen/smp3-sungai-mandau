<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SMP Negeri 3 Sungai Mandau') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased text-slate-900">
        @include('components.layout.page-loader')
        <div class="auth-shell page-fade">
            <div class="auth-card">
                <div class="border-b border-slate-200 px-6 py-5 text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-[var(--color-primary-soft)]">Portal Akademik</p>
                    <h1 class="mt-2 text-2xl font-bold leading-tight text-[var(--color-primary)] sm:text-[2rem]">Sistem Informasi SMP Negeri 3 Sungai Mandau</h1>
                    <p class="mt-2 text-sm text-slate-500">Masuk menggunakan akun resmi sekolah</p>
                </div>
                <div class="px-6 py-6 sm:px-7 sm:py-7">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
