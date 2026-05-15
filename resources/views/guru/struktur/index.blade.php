@extends('layouts.dashboard')
@section('title', 'Struktur Guru')
@section('heading', 'Struktur Guru Jurusan')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<style>
    .org-chart-stage {
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }

    .org-tree {
        min-width: 960px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
    }

    .org-node {
        width: 250px;
        border: 1px solid #cbd5e1;
        border-radius: 1rem;
        background: #fff;
        padding: 0.85rem;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }

    .org-node-head {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .org-avatar {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 999px;
        border: 2px solid #dbeafe;
        object-fit: cover;
    }

    .org-connector-v {
        width: 2px;
        height: 22px;
        background: #cbd5e1;
        border-radius: 999px;
    }

    .org-row-shell {
        width: min(100%, 1080px);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .org-row-line {
        width: min(92%, 1040px);
        height: 2px;
        background: #cbd5e1;
        border-radius: 999px;
    }

    .org-row {
        margin-top: 0.75rem;
        width: 100%;
        display: grid;
        gap: 0.85rem;
        justify-items: center;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    }

    .org-row .org-node {
        position: relative;
    }

    .org-row .org-node::before {
        content: "";
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 12px;
        background: #cbd5e1;
        border-radius: 999px;
    }
</style>
<div class="space-y-6">
    <section class="surface-card p-5">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Struktur Sekolah</p>
                <h2 class="mt-1 text-2xl font-bold text-[var(--color-primary)]">Struktur Jurusan {{ $jurusanNama }}</h2>
                <p class="mt-2 text-sm text-slate-600">Pimpinan sekolah ditampilkan umum, sedangkan data jurusan di bawah ini difokuskan untuk jurusan Anda saja.</p>
            </div>
            @if($guruLogin)
                <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-slate-500">Akun Anda</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $guruLogin->user?->name }}</p>
                    <p class="text-sm text-slate-600">{{ $guruLogin->jabatan_struktural ?? 'Guru Mata Pelajaran' }}</p>
                </div>
            @endif
        </div>
    </section>

    <section class="surface-card p-5">
        <form method="GET" class="grid gap-3 md:grid-cols-[1fr_auto_auto]">
            <input
                type="text"
                name="q"
                value="{{ $q }}"
                placeholder="Cari nama guru, jabatan, NIG, atau jurusan"
                class="rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]"
            >
            <button class="btn-brand rounded-xl bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Terapkan</button>
            <a href="{{ route('guru.struktur.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Reset</a>
        </form>
    </section>

    <section class="surface-card p-5">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h3 class="text-lg font-bold text-[var(--color-primary)]">Bagan Struktur Organisasi Jurusan</h3>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                {{ ($strukturPimpinan->count() + ($kepalaJurusan ? 1 : 0) + $guruKejuruanBagan->count()) }} posisi
            </span>
        </div>

        @php
            $pimpinanUtama = $kepalaSekolah ?? ($wakilKepala->first() ?? null);
        @endphp

        @if($pimpinanUtama)
            <div class="org-chart-stage">
                <div class="org-tree">
                    <article class="org-node">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-[var(--color-accent)]">{{ $pimpinanUtama->jabatan_struktural }}</p>
                        <div class="org-node-head mt-2">
                            <img
                                class="org-avatar"
                                src="{{ $pimpinanUtama->user?->foto_profil ? asset('storage/'.$pimpinanUtama->user->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode($pimpinanUtama->user?->name ?? 'Guru').'&background=1E3A5F&color=fff' }}"
                                alt="{{ $pimpinanUtama->user?->name }}"
                            >
                            <div>
                                <p class="text-sm font-bold text-slate-900">{{ $pimpinanUtama->user?->name }}</p>
                                <p class="text-xs text-slate-600">NIG: {{ $pimpinanUtama->nig }}</p>
                            </div>
                        </div>
                    </article>

                    @if($wakilKepala->isNotEmpty())
                        <div class="org-connector-v"></div>
                        <div class="org-row-shell">
                            <div class="org-row-line"></div>
                            <div class="org-row">
                                @foreach($wakilKepala as $wakil)
                                    <article class="org-node">
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-[var(--color-accent)]">{{ $wakil->jabatan_struktural }}</p>
                                        <div class="org-node-head mt-2">
                                            <img
                                                class="org-avatar"
                                                src="{{ $wakil->user?->foto_profil ? asset('storage/'.$wakil->user->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode($wakil->user?->name ?? 'Guru').'&background=1E3A5F&color=fff' }}"
                                                alt="{{ $wakil->user?->name }}"
                                            >
                                            <div>
                                                <p class="text-sm font-bold text-slate-900">{{ $wakil->user?->name }}</p>
                                                <p class="text-xs text-slate-600">NIG: {{ $wakil->nig }}</p>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($kepalaJurusan)
                        <div class="org-connector-v"></div>
                        <article class="org-node border-emerald-300 bg-emerald-50/50">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-emerald-700">
                                {{ $kepalaJurusan->jabatan_struktural ?: 'Kepala Jurusan '.$jurusanNama }}
                            </p>
                            <div class="org-node-head mt-2">
                                <img
                                    class="org-avatar"
                                    src="{{ $kepalaJurusan->user?->foto_profil ? asset('storage/'.$kepalaJurusan->user->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode($kepalaJurusan->user?->name ?? 'Guru').'&background=1E3A5F&color=fff' }}"
                                    alt="{{ $kepalaJurusan->user?->name }}"
                                >
                                <div>
                                    <p class="text-sm font-bold text-slate-900">{{ $kepalaJurusan->user?->name }}</p>
                                    <p class="text-xs text-slate-600">NIG: {{ $kepalaJurusan->nig }}</p>
                                </div>
                            </div>
                        </article>
                    @endif

                    @if($guruKejuruanBagan->isNotEmpty())
                        <div class="org-connector-v"></div>
                        <div class="org-row-shell">
                            <div class="org-row-line"></div>
                            <div class="org-row">
                                @foreach($guruKejuruanBagan as $guruBagan)
                                    <article class="org-node">
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.13em] text-slate-500">
                                            {{ $guruBagan->jabatan_struktural ?? 'Guru Mata Pelajaran Kejuruan' }}
                                        </p>
                                        <div class="org-node-head mt-2">
                                            <img
                                                class="org-avatar"
                                                src="{{ $guruBagan->user?->foto_profil ? asset('storage/'.$guruBagan->user->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode($guruBagan->user?->name ?? 'Guru').'&background=1E3A5F&color=fff' }}"
                                                alt="{{ $guruBagan->user?->name }}"
                                            >
                                            <div>
                                                <p class="text-sm font-bold text-slate-900">{{ $guruBagan->user?->name }}</p>
                                                <p class="text-xs text-slate-600">NIG: {{ $guruBagan->nig }}</p>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <p class="text-sm text-slate-500">Data bagan struktur belum tersedia.</p>
        @endif
    </section>

    <section class="surface-card p-5">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h3 class="text-lg font-bold text-[var(--color-primary)]">Guru Kejuruan {{ $jurusanNama }}</h3>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $guruKejuruan->total() }} guru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">NIG</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Bidang</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Jabatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($guruKejuruan as $guru)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $guru->nig }}</td>
                            <td class="px-4 py-3 text-slate-900">{{ $guru->user?->name }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $guru->keahlian_jurusan ?: ($guru->jurusan?->nama ?? '-') }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $guru->jabatan_struktural ?? 'Guru Mata Pelajaran Kejuruan' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data guru kejuruan untuk jurusan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $guruKejuruan->links() }}
        </div>
    </section>

    <section class="surface-card p-5">
        <div class="mb-4 flex items-center justify-between gap-3">
            <h3 class="text-lg font-bold text-[var(--color-primary)]">Guru Mata Pelajaran Non-Kejuruan Pendukung {{ $jurusanNama }}</h3>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $guruNonKejuruan->total() }} guru</span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">NIG</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Jurusan Asal</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600">Jabatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($guruNonKejuruan as $guru)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $guru->nig }}</td>
                            <td class="px-4 py-3 text-slate-900">{{ $guru->user?->name }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $guru->jurusan?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $guru->jabatan_struktural ?? 'Guru Mapel Umum' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada guru mapel non-kejuruan pendukung jurusan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $guruNonKejuruan->links() }}
        </div>
    </section>
</div>
@endsection
