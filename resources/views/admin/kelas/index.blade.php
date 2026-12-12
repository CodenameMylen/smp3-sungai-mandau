@extends('layouts.dashboard')
@section('title', 'Manajemen Kelas')
@section('heading', 'Manajemen Kelas')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="space-y-6">
    <!-- Header & Action -->
    <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <div>
            <h1 class="text-xl font-bold text-[var(--color-primary)]">Manajemen Kelas</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar kelas akademik aktif, wali kelas, peminatan jurusan, dan kuota daya tampung.</p>
        </div>
        <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-[var(--color-primary)] hover:bg-slate-800 px-4 py-2.5 text-sm font-bold text-white shadow-sm transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kelas Baru
        </a>
    </div>

    <!-- Quick Stats -->
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $allClasses = \App\Models\SchoolClass::all();
            $totalCount = $allClasses->count();
            $xCount = $allClasses->where('tingkat', 1)->count();
            $xiCount = $allClasses->where('tingkat', 2)->count();
            $xiiCount = $allClasses->where('tingkat', 3)->count();
        @endphp
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <span class="inline-flex rounded-lg bg-sky-50 p-2 text-sky-600">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
            </span>
            <div class="mt-4">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Total Semua Kelas</p>
                <p class="mt-1 text-2xl font-bold text-[var(--color-primary)]">{{ $totalCount }}</p>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <span class="inline-flex rounded-lg bg-emerald-50 p-2 text-emerald-600">
                <span class="text-sm font-black">VII</span>
            </span>
            <div class="mt-4">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kelas VII (Tingkat 7)</p>
                <p class="mt-1 text-2xl font-bold text-[var(--color-primary)]">{{ $xCount }} <span class="text-xs font-normal text-slate-400">({{ $xCount * 48 }} Kuota PPDB)</span></p>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <span class="inline-flex rounded-lg bg-amber-50 p-2 text-amber-600">
                <span class="text-sm font-black">VIII</span>
            </span>
            <div class="mt-4">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kelas VIII (Tingkat 8)</p>
                <p class="mt-1 text-2xl font-bold text-[var(--color-primary)]">{{ $xiCount }}</p>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <span class="inline-flex rounded-lg bg-rose-50 p-2 text-rose-600">
                <span class="text-sm font-black">IX</span>
            </span>
            <div class="mt-4">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Kelas IX (Tingkat 9)</p>
                <p class="mt-1 text-2xl font-bold text-[var(--color-primary)]">{{ $xiiCount }}</p>
            </div>
        </div>
    </div>

    <!-- Alert Success -->
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-sm font-semibold">{{ session('success') }}</p>
        </div>
    @endif

    <!-- Data Table -->
    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Nama Kelas</th>
                        <th class="px-6 py-4 font-semibold">Tingkat</th>
                        <th class="px-6 py-4 font-semibold">Jurusan</th>
                        <th class="px-6 py-4 font-semibold">Wali Kelas</th>
                        <th class="px-6 py-4 font-semibold">Tahun Pelajaran</th>
                        <th class="px-6 py-4 font-semibold">Kapasitas</th>
                        <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($items as $item)
                        <tr class="hover:bg-slate-50 transition duration-150">
                            <td class="px-6 py-4 font-bold text-[var(--color-primary)]">
                                {{ $item->nama }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold @if($item->tingkat == 1) bg-emerald-100 text-emerald-800 @elseif($item->tingkat == 2) bg-amber-100 text-amber-800 @else bg-rose-100 text-rose-800 @endif">
                                    Kelas {{ $item->tingkat == 1 ? 'VII' : ($item->tingkat == 2 ? 'VIII' : 'IX') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ $item->jurusan?->nama ?? '-' }}
                                @if($item->subJurusan)
                                    <div class="text-xs text-slate-400 font-semibold">{{ $item->subJurusan->nama }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($item->waliKelas)
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 items-center justify-center rounded-full bg-slate-100 text-[10px] font-bold text-slate-600">
                                            {{ strtoupper(substr($item->waliKelas->user->name, 0, 2)) }}
                                        </div>
                                        <div class="text-slate-800 font-medium">{{ $item->waliKelas->user->name }}</div>
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs italic">Belum ditentukan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 font-medium">
                                TA {{ $item->tahun_ajaran }}
                                <span class="block text-xs text-slate-400">Semester {{ ucfirst($item->semester) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-1.5 rounded-lg bg-slate-100 px-2 py-1 text-xs font-semibold text-slate-600">
                                    <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                    Maks 48 Siswa
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-3">
                                    <a href="{{ route('admin.kelas.edit', $item) }}" class="rounded-lg border border-slate-200 bg-white p-1.5 text-slate-600 hover:text-[var(--color-primary)] hover:border-[var(--color-primary)] shadow-sm transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                    <form method="POST" action="{{ route('admin.kelas.destroy', $item) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-slate-200 bg-white p-1.5 text-rose-600 hover:bg-rose-50 hover:border-rose-300 shadow-sm transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="h-10 w-10 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                    <p class="font-semibold text-slate-600">Belum ada kelas terdaftar</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Mulai dengan menambahkan kelas baru.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $items->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
