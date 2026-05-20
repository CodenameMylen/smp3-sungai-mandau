@extends('layouts.public')
@section('title', 'Ranking PPDB - SMK Adiwiyata')

@push('styles')
<style>
    .ranking-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #163458 100%);
        position: relative;
        overflow: hidden;
    }
    .ranking-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    .rank-gold { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; }
    .rank-silver { background: linear-gradient(135deg, #94a3b8, #64748b); color: #fff; }
    .rank-bronze { background: linear-gradient(135deg, #cd7f32, #a0522d); color: #fff; }
    .table-row-hover:hover { background: #f8faff; transform: translateX(2px); transition: all 0.15s; }
    .filter-select {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236b7280'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 1.25rem;
        padding-right: 2.5rem;
    }
</style>
@endpush

@section('content')

{{-- ===== HERO ===== --}}
<section class="ranking-hero py-14 px-4">
    <div class="relative z-10 max-w-4xl mx-auto text-center">
        <span class="inline-block rounded-full bg-white/10 border border-white/20 px-4 py-1 text-xs font-semibold uppercase tracking-widest text-[#f0c040] mb-4">
            Penerimaan Peserta Didik Baru
        </span>
        <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">
            Peringkat PPDB <br class="md:hidden"> Siswa Baru
        </h1>
        <p class="mt-3 text-slate-300 text-sm md:text-base max-w-xl mx-auto">
            Peringkat diurutkan berdasarkan nilai rata-rata rapor tertinggi. Pilih jurusan untuk melihat ranking spesifik.
        </p>

        {{-- Filter Jurusan --}}
        <form method="GET" class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <div class="relative">
                <select name="jurusan_id" onchange="this.form.submit()"
                    class="filter-select rounded-xl border border-white/20 bg-white/10 backdrop-blur-sm text-white text-sm px-5 py-3 min-w-[260px] focus:outline-none focus:ring-2 focus:ring-[#f0c040]/50 cursor-pointer">
                    <option value="0" class="bg-slate-800 text-white">🏫 Semua Jurusan</option>
                    @foreach($jurusans as $j)
                        <option value="{{ $j->id }}" @selected($selectedJurusanId == $j->id) class="bg-slate-800 text-white">
                            {{ $j->kode }}. {{ $j->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if($selectedJurusan)
                <div class="flex items-center gap-2 rounded-xl bg-[#f0c040]/20 border border-[#f0c040]/40 px-4 py-2.5">
                    <svg class="h-4 w-4 text-[#f0c040]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-sm font-bold text-[#f0c040]">Kuota: {{ $quota }} Siswa</span>
                </div>
            @endif
        </form>

        {{-- Stats Row --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-6">
            <div class="text-center">
                <div class="text-2xl font-extrabold text-white">{{ $registrations->total() }}</div>
                <div class="text-xs text-slate-400">Total Pendaftar</div>
            </div>
            <div class="h-8 w-px bg-white/20"></div>
            <div class="text-center">
                <div class="text-2xl font-extrabold text-emerald-400">
                    {{ \App\Models\StudentRegistration::where('status','approved')->count() }}
                </div>
                <div class="text-xs text-slate-400">Sudah Disetujui</div>
            </div>
            <div class="h-8 w-px bg-white/20"></div>
            <div class="text-center">
                <div class="text-2xl font-extrabold text-amber-400">
                    {{ \App\Models\StudentRegistration::where('status','pending')->whereNotNull('nilai_rata_rata')->count() }}
                </div>
                <div class="text-xs text-slate-400">Sedang Diproses</div>
            </div>
            <div class="h-8 w-px bg-white/20"></div>
            <div class="text-center">
                <div class="text-2xl font-extrabold text-blue-400">
                    {{ \App\Models\Jurusan::count() }}
                </div>
                <div class="text-xs text-slate-400">Jurusan Tersedia</div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CONTENT ===== --}}
<div class="max-w-5xl mx-auto px-4 py-8 space-y-5">

    {{-- CTA Banner --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-700 p-5 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-lg">
        <div class="absolute right-0 top-0 opacity-10">
            <svg class="h-32 w-32 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/>
            </svg>
        </div>
        <div class="text-white">
            <p class="font-bold text-base">Belum mendaftar PPDB?</p>
            <p class="text-blue-200 text-sm mt-0.5">Login atau buat akun untuk mengisi formulir pendaftaran siswa baru.</p>
        </div>
        <a href="{{ route('pendaftar.daftar-siswa.create') }}"
           class="shrink-0 rounded-xl bg-white px-6 py-2.5 text-sm font-bold text-indigo-700 hover:bg-indigo-50 transition shadow-md">
            Daftar Sekarang →
        </a>
    </div>

    {{-- Tabel --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        {{-- Table Header --}}
        <div class="flex items-center justify-between border-b border-slate-100 bg-slate-50/80 px-6 py-4">
            <div>
                <h2 class="font-extrabold text-slate-800 text-base">
                    @if($selectedJurusan)
                        📊 Ranking: {{ $selectedJurusan->nama }}
                    @else
                        📊 Ranking Semua Jurusan
                    @endif
                </h2>
                @if($selectedJurusan && $quota > 0)
                    <p class="text-xs text-slate-500 mt-0.5">Kuota diterima: <span class="font-semibold text-indigo-600">{{ $quota }} siswa</span></p>
                @endif
            </div>
            <span class="rounded-full bg-indigo-50 border border-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-600">
                {{ $registrations->total() }} pendaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50 text-left text-[11px] font-bold uppercase tracking-widest text-slate-400">
                        <th class="px-6 py-3 w-28">Peringkat</th>
                        <th class="px-4 py-3">Nama Pendaftar</th>
                        <th class="px-4 py-3">Jurusan Pilihan</th>
                        <th class="px-4 py-3 text-center">Nilai</th>
                        <th class="px-4 py-3 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($registrations as $index => $item)
                    @php
                        $rank = ($registrations->currentPage() - 1) * $registrations->perPage() + $index + 1;
                        $isWithinQuota = $quota > 0 && $rank <= $quota;
                        $isOutOfQuota  = $quota > 0 && $rank > $quota;
                    @endphp
                    <tr class="table-row-hover">
                        {{-- Rank --}}
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                @if($rank === 1)
                                    <span class="rank-gold inline-flex h-9 w-9 items-center justify-center rounded-full text-sm font-extrabold shadow-sm">1</span>
                                @elseif($rank === 2)
                                    <span class="rank-silver inline-flex h-9 w-9 items-center justify-center rounded-full text-sm font-extrabold shadow-sm">2</span>
                                @elseif($rank === 3)
                                    <span class="rank-bronze inline-flex h-9 w-9 items-center justify-center rounded-full text-sm font-extrabold shadow-sm">3</span>
                                @else
                                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-sm font-bold text-slate-600">#{{ $rank }}</span>
                                @endif
                                @if($quota > 0)
                                    <span @class([
                                        'hidden sm:inline-flex rounded-full px-2 py-0.5 text-[10px] font-bold',
                                        'bg-emerald-100 text-emerald-700' => $isWithinQuota,
                                        'bg-red-50 text-red-500' => $isOutOfQuota,
                                    ])>
                                        {{ $isWithinQuota ? '✓ Lolos' : '✗ Kuota' }}
                                    </span>
                                @endif
                            </div>
                        </td>

                        {{-- Nama --}}
                        <td class="px-4 py-4">
                            <div class="font-semibold text-slate-800">{{ $item->nama_lengkap }}</div>
                            <div class="text-xs text-slate-400">Daftar: {{ $item->created_at->format('d M Y') }}</div>
                        </td>

                        {{-- Jurusan --}}
                        <td class="px-4 py-4">
                            <div class="font-medium text-slate-700">{{ $item->jurusan?->nama ?? '-' }}</div>
                            @if($item->subJurusan)
                                <div class="text-xs text-slate-400">{{ $item->subJurusan->nama }}</div>
                            @endif
                        </td>

                        {{-- Nilai --}}
                        <td class="px-4 py-4 text-center">
                            <div class="inline-flex flex-col items-center">
                                <span class="text-xl font-extrabold text-indigo-700 leading-none">
                                    {{ number_format((float)$item->nilai_rata_rata, 2) }}
                                </span>
                                <span class="text-[10px] text-slate-400 mt-0.5">rata-rata</span>
                            </div>
                        </td>

                        {{-- Status --}}
                        <td class="px-4 py-4 text-center">
                            @php
                                [$bg, $dot, $label] = match($item->status) {
                                    'approved'          => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500', 'Disetujui'],
                                    'rejected'          => ['bg-red-50 text-red-600 border-red-200', 'bg-red-500', 'Ditolak'],
                                    'revision_requested'=> ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500', 'Revisi'],
                                    default             => ['bg-slate-50 text-slate-600 border-slate-200', 'bg-slate-400', 'Menunggu'],
                                };
                            @endphp
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-semibold {{ $bg }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
                                {{ $label }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                                    <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-600">Belum ada data</p>
                                    <p class="text-sm text-slate-400">Belum ada pendaftar untuk jurusan ini.</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
        <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-3">
            {{ $registrations->links() }}
        </div>
        @endif
    </div>

    {{-- Keterangan --}}
    <div class="rounded-xl border border-amber-100 bg-amber-50 p-4">
        <div class="flex gap-3">
            <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="text-xs text-amber-800 space-y-1">
                <p class="font-semibold text-amber-900">Keterangan Ranking:</p>
                <p>• Nilai rata-rata dihitung dari Bahasa Indonesia, Matematika, IPA, dan Bahasa Inggris.</p>
                <p>• Jika nilai sama, pendaftar yang lebih awal mendaftar mendapat peringkat lebih tinggi.</p>
                <p>• Peringkat bersifat sementara dan dapat berubah seiring bertambahnya pendaftar.</p>
                <p>• Keputusan akhir penerimaan siswa baru merupakan wewenang penuh pihak sekolah.</p>
            </div>
        </div>
    </div>
</div>

@endsection
