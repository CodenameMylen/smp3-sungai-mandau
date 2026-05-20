@extends('layouts.public')
@section('title', 'Dashboard Pendaftar PPDB')
@section('content')

<div class="max-w-3xl mx-auto px-4 py-8 space-y-6">

    {{-- Header Card --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[var(--color-primary)] to-indigo-800 p-6 md:p-8 text-white shadow-xl">
        <div class="absolute inset-0 opacity-10">
            <svg viewBox="0 0 400 400" class="h-full w-full"><circle cx="350" cy="50" r="150" fill="white"/><circle cx="50" cy="350" r="100" fill="white"/></svg>
        </div>
        <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <p class="text-indigo-200 text-sm font-medium">Portal PPDB · SMK Adiwiyata</p>
                <h1 class="mt-1 text-2xl font-extrabold">Halo, {{ auth()->user()->name }}! 👋</h1>
                <p class="mt-1 text-indigo-200 text-sm">Pantau status pendaftaran PPDB Anda di sini.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-white/30 bg-white/10 px-4 py-2 text-sm font-semibold text-white backdrop-blur-sm hover:bg-white/20 transition flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar Akun
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
        <svg class="h-5 w-5 flex-shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
        <svg class="h-5 w-5 flex-shrink-0 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('error') }}
    </div>
    @endif

    @if(!$hasRegistered)
    {{-- Belum Daftar --}}
    <div class="rounded-2xl border-2 border-dashed border-indigo-200 bg-white p-8 text-center shadow-sm">
        <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-indigo-50">
            <svg class="h-10 w-10 text-[var(--color-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-slate-900">Formulir Belum Diisi</h2>
        <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto">Anda belum mengajukan pendaftaran PPDB. Klik tombol di bawah untuk mulai mengisi data.</p>
        <a href="{{ route('pendaftar.daftar-siswa.create') }}"
           class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[var(--color-primary)] px-8 py-3.5 text-sm font-bold text-white shadow-lg hover:bg-indigo-700 hover:shadow-indigo-200 hover:-translate-y-0.5 transition-all duration-200">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Mulai Daftar PPDB Siswa Baru
        </a>
    </div>

    @else

    @php
        $status = $registrationData->status;
        $configs = [
            'approved' => [
                'bg'        => 'from-emerald-500 to-teal-600',
                'light'     => 'bg-emerald-50 border-emerald-200',
                'badge'     => 'bg-emerald-100 text-emerald-800',
                'label'     => '✓ Pendaftaran Disetujui',
                'desc'      => 'Selamat! Data Anda telah diverifikasi dan disetujui oleh Admin.',
            ],
            'rejected' => [
                'bg'        => 'from-red-500 to-rose-600',
                'light'     => 'bg-red-50 border-red-200',
                'badge'     => 'bg-red-100 text-red-800',
                'label'     => '✗ Pendaftaran Ditolak',
                'desc'      => 'Mohon maaf, pendaftaran Anda tidak dapat diproses. Lihat catatan dari Admin di bawah.',
            ],
            'revision_requested' => [
                'bg'        => 'from-amber-500 to-orange-600',
                'light'     => 'bg-amber-50 border-amber-200',
                'badge'     => 'bg-amber-100 text-amber-800',
                'label'     => '⟳ Perlu Perbaikan Data',
                'desc'      => 'Admin meminta Anda untuk memperbaiki dan mengirim ulang formulir pendaftaran.',
            ],
            'pending' => [
                'bg'        => 'from-slate-400 to-slate-600',
                'light'     => 'bg-slate-50 border-slate-200',
                'badge'     => 'bg-slate-100 text-slate-700',
                'label'     => '⏳ Sedang Menunggu Verifikasi',
                'desc'      => 'Data Anda sudah kami terima. Mohon tunggu, Admin sedang memverifikasi pendaftaran Anda.',
            ],
        ];
        $cfg = $configs[$status] ?? $configs['pending'];
    @endphp

    {{-- Status Card --}}
    <div class="overflow-hidden rounded-2xl border shadow-sm {{ $cfg['light'] }}">
        <div class="bg-gradient-to-r {{ $cfg['bg'] }} px-6 py-4">
            <p class="text-lg font-bold text-white">{{ $cfg['label'] }}</p>
        </div>
        <div class="p-6 space-y-4">
            <p class="text-sm text-slate-700">{{ $cfg['desc'] }}</p>

            {{-- Info Grid --}}
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3">
                <div class="rounded-xl bg-white p-3 shadow-sm border border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Jenis Daftar</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $registrationType }}</p>
                </div>
                <div class="rounded-xl bg-white p-3 shadow-sm border border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tanggal Daftar</p>
                    <p class="mt-1 text-sm font-bold text-slate-800">{{ $registrationData->created_at->format('d M Y') }}</p>
                </div>
                <div class="rounded-xl bg-white p-3 shadow-sm border border-slate-100">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Status</p>
                    <span class="mt-1 inline-flex rounded-full px-2.5 py-1 text-xs font-bold {{ $cfg['badge'] }}">
                        {{ ucfirst(str_replace('_', ' ', $status)) }}
                    </span>
                </div>
            </div>

            {{-- Catatan Admin --}}
            @if($registrationData->catatan)
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                <p class="text-xs font-bold uppercase tracking-wider text-amber-600 mb-2">📋 Catatan dari Admin</p>
                <p class="text-sm text-amber-900 leading-relaxed italic">"{{ $registrationData->catatan }}"</p>
            </div>
            @endif

            {{-- Tombol Kirim Ulang --}}
            @if($status === 'revision_requested')
            <a href="{{ $registrationType === 'Siswa' ? route('pendaftar.daftar-siswa.create') : route('pendaftar.daftar-guru.create') }}"
               class="flex w-full items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-white hover:bg-amber-600 hover:-translate-y-0.5 transition-all duration-200 shadow-md shadow-amber-200">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Perbaiki & Kirim Ulang Formulir
            </a>
            @endif
        </div>
    </div>

    {{-- Info Approved: Tampilkan Kredensial --}}
    @if($status === 'approved')
    @php
        $nisn     = $registrationData->assigned_nisn ?? null;
        $nomor    = $registrationData->assigned_nomor_induk ?? null;
        $password = $registrationData->assigned_password_hint ?? null;
    @endphp

    @if($nisn || $password)
    {{-- Kredensial Akun Siswa --}}
    <div class="overflow-hidden rounded-2xl border-2 border-emerald-300 bg-white shadow-lg">
        <div class="bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-4 flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <div>
                <p class="font-extrabold text-white text-base">🎉 Akun Siswa Anda Sudah Siap!</p>
                <p class="text-emerald-100 text-xs">Simpan informasi ini dengan aman. Gunakan untuk login ke sistem sekolah.</p>
            </div>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid gap-3 sm:grid-cols-2">
                {{-- NISN --}}
                @if($nisn)
                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-600 mb-1">📋 NISN / Nomor Induk Siswa</p>
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-2xl font-extrabold text-slate-900 font-mono tracking-wider">{{ $nisn }}</p>
                        <button onclick="navigator.clipboard.writeText('{{ $nisn }}'); this.textContent='✓ Disalin!'; setTimeout(()=>this.textContent='Salin',2000)"
                            class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 transition shrink-0">
                            Salin
                        </button>
                    </div>
                </div>
                @endif

                {{-- Password --}}
                @if($password)
                <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
                    <p class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600 mb-1">🔑 Password Awal</p>
                    <div class="flex items-center justify-between gap-2">
                        <p id="passField" class="text-2xl font-extrabold text-slate-900 font-mono tracking-wider">••••••••</p>
                        <div class="flex gap-1.5 shrink-0">
                            <button onclick="
                                    var f=document.getElementById('passField');
                                    var v='{{ $password }}';
                                    f.textContent = f.textContent==='••••••••' ? v : '••••••••';
                                " class="rounded-lg bg-blue-100 px-2 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-200 transition">
                                👁
                            </button>
                            <button onclick="navigator.clipboard.writeText('{{ $password }}'); this.textContent='✓'; setTimeout(()=>this.textContent='Salin',2000)"
                                class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-700 transition">
                                Salin
                            </button>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            {{-- Cara Login --}}
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-bold text-slate-700 mb-2">📌 Cara Login ke Sistem Sekolah:</p>
                <ol class="text-xs text-slate-600 space-y-1 list-decimal list-inside leading-relaxed">
                    <li>Buka halaman <a href="{{ route('login') }}" class="text-indigo-600 font-semibold underline">Login →</a></li>
                    <li>Masukkan email: <span class="font-mono font-semibold text-slate-800">{{ auth()->user()->email }}</span></li>
                    <li>Masukkan password awal di atas</li>
                    <li>Segera ganti password setelah login pertama</li>
                </ol>
            </div>

            <div class="flex items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 p-3">
                <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="text-xs text-amber-800">Jaga kerahasiaan password ini. Jangan bagikan kepada siapa pun. Segera ganti password setelah login pertama kali.</p>
            </div>
        </div>
    </div>
    @else
    {{-- Belum ada kredensial --}}
    <div class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-teal-50 p-6 shadow-sm">
        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-emerald-100">
                <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-900">Menunggu Pemberian Akun</h3>
                <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                    Pendaftaran Anda telah disetujui! Admin sedang mempersiapkan akun siswa Anda. NISN dan password login akan muncul di sini setelah disiapkan oleh admin. Mohon bersabar.
                </p>
            </div>
        </div>
    </div>
    @endif

    @endif

    @endif

</div>
@endsection
