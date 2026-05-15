@extends('layouts.dashboard')
@section('title', 'PPDB')
@section('heading', 'PPDB')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="space-y-6">
    <div class="surface-card p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-lg font-bold text-[var(--color-primary)]">Seleksi PPDB Siswa</h2>
                <p class="mt-1 text-sm text-slate-600">Kuota per jurusan: {{ $quotaPerJurusan }} siswa dengan nilai rata-rata tertinggi.</p>
            </div>
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <select name="jurusan_id" class="rounded-lg border-slate-300 text-sm">
                    <option value="0">Semua Jurusan</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected((int) $selectedJurusanId === (int) $jurusan->id)>{{ $jurusan->kode }}. {{ $jurusan->nama }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($selectedStatus === 'pending')>Pending</option>
                    <option value="approved" @selected($selectedStatus === 'approved')>Approved</option>
                    <option value="rejected" @selected($selectedStatus === 'rejected')>Rejected</option>
                </select>
                <button class="btn-brand rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Terapkan</button>
            </form>
        </div>

        <div class="mt-4 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            @forelse($jurusanStatistics as $stat)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-[var(--color-primary)]">{{ $stat['jurusan']->kode }}. {{ $stat['jurusan']->nama }}</p>
                    <p class="mt-2 text-xs text-slate-500">Pendaftar: <span class="font-semibold text-slate-700">{{ number_format($stat['total']) }}</span></p>
                    <p class="mt-1 text-xs text-slate-500">Top Score: <span class="font-semibold text-slate-700">{{ number_format((float) $stat['top_score'], 2, ',', '.') }}</span></p>
                    <p class="mt-1 text-xs text-slate-500">Cutoff Kuota: <span class="font-semibold text-slate-700">{{ $stat['cutoff_score'] !== null ? number_format((float) $stat['cutoff_score'], 2, ',', '.') : '-' }}</span></p>
                    <p class="mt-1 text-xs text-slate-500">Masuk Kuota: <span class="font-semibold text-emerald-600">{{ number_format($stat['accepted_count']) }}</span></p>
                </div>
            @empty
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 md:col-span-2 xl:col-span-4">
                    Belum ada data nilai pendaftar siswa.
                </div>
            @endforelse
        </div>
    </div>

    <div class="surface-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Peringkat Jurusan</th>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Jurusan</th>
                        <th class="px-4 py-3 font-semibold">Sub-Jurusan</th>
                        <th class="px-4 py-3 font-semibold">Rata-Rata</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($studentRegistrations as $item)
                        @php
                            $info = $rankingInfo[$item->id] ?? ['rank' => null, 'is_within_quota' => false, 'cutoff_score' => null];
                        @endphp
                        <tr>
                            <td class="px-4 py-3">
                                @if($info['rank'] !== null)
                                    <div class="font-semibold text-[var(--color-primary)]">#{{ $info['rank'] }}</div>
                                    <div class="mt-1 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $info['is_within_quota'] ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $info['is_within_quota'] ? 'Masuk Kuota' : 'Di Luar Kuota' }}
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $item->nama_lengkap }}</div>
                                <div class="text-xs text-slate-500">{{ $item->email }}</div>
                            </td>
                            <td class="px-4 py-3">{{ $item->jurusan?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $item->subJurusan?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $item->nilai_rata_rata !== null ? number_format((float) $item->nilai_rata_rata, 2, ',', '.') : '-' }}</div>
                                @if($info['cutoff_score'] !== null)
                                    <div class="text-xs text-slate-500">Cutoff: {{ number_format((float) $info['cutoff_score'], 2, ',', '.') }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $item->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <form method="POST" action="{{ route('admin.ppdb.siswa.approve', $item) }}">
                                        @csrf
                                        <button class="btn-brand rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.ppdb.siswa.reject', $item) }}">
                                        @csrf
                                        <button class="btn-brand rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white">Reject</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada pendaftar siswa untuk filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $studentRegistrations->links() }}
        </div>
    </div>

    <div class="surface-card p-5">
        <h3 class="text-base font-semibold text-[var(--color-primary)]">Pendaftar Guru</h3>
        <div class="mt-3 space-y-3">
            @foreach($teacherRegistrations as $item)
                <div class="rounded-xl border border-slate-200 p-3 text-sm">
                    <p class="font-semibold text-slate-800">{{ $item->nama_lengkap }} <span class="font-normal text-slate-500">({{ $item->status }})</span></p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('admin.ppdb.guru.approve', $item) }}">@csrf <button class="btn-brand rounded bg-emerald-600 px-3 py-1 text-white">Approve</button></form>
                        <form method="POST" action="{{ route('admin.ppdb.guru.reject', $item) }}">@csrf <button class="btn-brand rounded bg-red-600 px-3 py-1 text-white">Reject</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">{{ $teacherRegistrations->links() }}</div>
    </div>
</div>
@endsection
