@extends('layouts.dashboard')
@section('title', 'Manajemen Guru')
@section('heading', 'Manajemen Guru')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-5 shadow-sm">
    @if(null === $selectedJurusan)
        <div class="mb-6">
            <h2 class="text-lg font-semibold text-slate-900">Pilih Jurusan / Program Keahlian</h2>
            <p class="text-sm text-slate-500">Silakan pilih jurusan terlebih dahulu untuk mengelola daftar guru.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($jurusans as $jurusan)
                <a href="{{ route('admin.guru.index', ['jurusan_id' => $jurusan->id]) }}" class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-slate-200 bg-slate-50/50 p-5 transition-all duration-300 hover:border-[var(--color-primary)] hover:bg-white hover:shadow-lg hover:-translate-y-1">
                    <div>
                        <div class="flex items-start justify-between">
                            <span class="rounded-lg bg-[var(--color-primary)]/10 px-2.5 py-1 text-xs font-semibold text-[var(--color-primary)]">
                                {{ $jurusan->kode }}
                            </span>
                            <svg class="h-5 w-5 text-slate-400 transition-transform duration-300 group-hover:translate-x-1 group-hover:text-[var(--color-primary)]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-base font-bold text-slate-900 group-hover:text-[var(--color-primary)]">
                            {{ $jurusan->nama }}
                        </h3>
                        <p class="mt-2 text-xs text-slate-500 line-clamp-2">
                            {{ $jurusan->deskripsi ?? 'Pengelolaan guru untuk kompetensi keahlian ' . $jurusan->nama }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    @else
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.guru.index') }}" class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 transition-all hover:bg-slate-50 hover:text-slate-900">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Kompetensi Keahlian</span>
                    <h2 class="text-xl font-bold text-slate-900">{{ $selectedJurusan->nama }} ({{ $selectedJurusan->kode }})</h2>
                </div>
            </div>
            <a href="{{ route('admin.guru.index') }}" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                Kembali Pilih Jurusan
            </a>
        </div>

        @if($items->isEmpty())
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <div class="rounded-full bg-slate-100 p-4 text-slate-400">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-900">Belum Ada Guru</h3>
                <p class="mt-1 text-sm text-slate-500">Tidak ada guru yang terdaftar di bawah jurusan ini.</p>
            </div>
        @else
            @foreach($items as $item)
            <div class="mb-4 rounded-2xl border border-slate-200 bg-slate-50/60 p-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-lg font-semibold text-slate-900">{{ $item->user?->name }}</p>
                        <p class="text-sm text-slate-600">NIG: {{ $item->nig }} | Jurusan: {{ $item->jurusan?->nama ?? '-' }}</p>
                        <p class="mt-1 text-sm text-slate-600">Jabatan saat ini: {{ $item->jabatan_struktural ?? 'Belum diatur' }}</p>
                    </div>
                    @if($item->is_kepala_jurusan)
                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Kepala Jurusan</span>
                    @endif
                </div>

                <div class="mt-4 grid gap-4 xl:grid-cols-3 items-stretch">
                    <form method="POST" action="{{ route('admin.guru.assign', $item) }}" class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-4">
                        @csrf
                        <div>
                            <p class="mb-3 text-sm font-semibold text-slate-700">Assign Kelas Mapel</p>
                            <div class="grid gap-2 lg:grid-cols-2">
                                <input name="subject_id" placeholder="ID Mapel" class="rounded-lg border-slate-300 w-full text-sm" required>
                                <input name="school_class_id" placeholder="ID Kelas" class="rounded-lg border-slate-300 w-full text-sm" required>
                                <input name="semester" placeholder="Semester" class="rounded-lg border-slate-300 w-full text-sm" required>
                                <input name="tahun_ajaran" placeholder="Tahun Ajaran" class="rounded-lg border-slate-300 w-full text-sm" required>
                            </div>
                        </div>
                        <button class="mt-4 w-full rounded-lg bg-[var(--color-primary)] px-3 py-2 text-white text-sm font-semibold hover:bg-[var(--color-primary)]/90 transition-colors">Simpan Assign</button>
                    </form>

                    <form method="POST" action="{{ route('admin.guru.struktur.update', $item) }}" class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <p class="mb-3 text-sm font-semibold text-slate-700">Atur Struktur Organisasi</p>
                            <div class="grid gap-2">
                                <select name="jabatan_struktural" class="rounded-lg border-slate-300 w-full text-sm">
                                    <option value="">Pilih jabatan struktural</option>
                                    @foreach($jabatanOptions as $jabatan)
                                        <option value="{{ $jabatan }}" @selected($item->jabatan_struktural === $jabatan)>{{ $jabatan }}</option>
                                    @endforeach
                                </select>
                                <input type="number" name="urutan_struktur" min="1" max="999" value="{{ $item->urutan_struktur ?? 999 }}" placeholder="Urutan struktur (1 paling atas)" class="rounded-lg border-slate-300 w-full text-sm">
                                <label class="mt-1 inline-flex items-center gap-2 text-xs text-slate-600">
                                    <input type="checkbox" name="is_kepala_jurusan" value="1" @checked($item->is_kepala_jurusan) class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                                    Tetapkan sebagai Kepala Jurusan
                                </label>
                            </div>
                        </div>
                        <button class="mt-4 w-full rounded-lg bg-[var(--color-primary)] px-3 py-2 text-white text-sm font-semibold hover:bg-[var(--color-primary)]/90 transition-colors">Simpan Struktur</button>
                    </form>

                    <form method="POST" action="{{ route('admin.guru.wali-kelas.update', $item) }}" class="flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <p class="mb-3 text-sm font-semibold text-slate-700">Assign Wali Kelas</p>
                            <div class="grid gap-2">
                                <select name="school_class_id" class="rounded-lg border-slate-300 w-full text-sm">
                                    <option value="">Bukan Wali Kelas (Kosongkan)</option>
                                    @foreach($classes->where('jurusan_id', $item->jurusan_id) as $class)
                                        @php
                                            $isCurrentWali = $item->waliKelasClasses->contains('id', $class->id);
                                        @endphp
                                        <option value="{{ $class->id }}" @selected($isCurrentWali)>
                                            {{ $class->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-xs text-slate-500 mt-1">
                                    @if($item->waliKelasClasses->isNotEmpty())
                                        Saat ini wali kelas: <strong>{{ $item->waliKelasClasses->pluck('nama')->implode(', ') }}</strong>
                                    @else
                                        Saat ini: Bukan wali kelas
                                    @endif
                                </p>
                            </div>
                        </div>
                        <button class="mt-4 w-full rounded-lg bg-[var(--color-primary)] px-3 py-2 text-white text-sm font-semibold hover:bg-[var(--color-primary)]/90 transition-colors">Simpan Wali Kelas</button>
                    </form>
                </div>
            </div>
            @endforeach
            <div>{{ $items->links() }}</div>
        @endif
    @endif
</div>
</div>
@endsection
