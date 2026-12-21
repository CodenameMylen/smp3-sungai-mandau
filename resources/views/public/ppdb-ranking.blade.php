@extends('layouts.public')
@section('title', 'Peringkat PPDB — SMP Negeri 3 Sungai Mandau')

@section('content')
@php
    $approvedCount = \App\Models\StudentRegistration::where('status', 'approved')->count();
    $pendingCount = \App\Models\StudentRegistration::where('status', 'pending')->whereNotNull('nilai_rata_rata')->count();
    $programCount = \App\Models\Jurusan::count();
@endphp

<section class="border-b border-[#DDD8CE] pb-8 pt-4">
    <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
        <div class="max-w-2xl">
            <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">
                PPDB Online • Tahun Pelajaran 2025 / 2026
            </p>
            <h1 class="font-editorial mt-2 text-4xl leading-tight text-[#1C1917] lg:text-5xl">
                Peringkat Seleksi PPDB Siswa Baru
            </h1>
            <p class="mt-3 text-sm leading-relaxed text-[#57534E]">
                Daftar peringkat sementara calon peserta didik SMP Negeri 3 Sungai Mandau berdasarkan nilai rata-rata rapor tertinggi.
            </p>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select name="jurusan_id" onchange="this.form.submit()"
                class="rounded border border-[#DDD8CE] bg-white px-4 py-2.5 text-sm font-medium text-[#1C1917] focus:border-[#143D2B] focus:outline-none">
                <option value="0">Semua Program</option>
                @foreach($jurusans as $j)
                    <option value="{{ $j->id }}" @selected($selectedJurusanId == $j->id)>
                        {{ $j->kode }}. {{ $j->nama }}
                    </option>
                @endforeach
            </select>
            @if($selectedJurusan)
                <span class="rounded border border-[#143D2B] bg-[#F2EFE9] px-3.5 py-2.5 font-mono-meta text-xs font-bold text-[#143D2B]">
                    Kuota: {{ $quota }} Siswa
                </span>
            @endif
        </form>
    </div>

    <div class="mt-8 grid divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-[#F2EFE9] sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4">
        <div class="p-4">
            <p class="font-mono-meta text-[11px] font-bold uppercase text-[#78716C]">Total Pendaftar</p>
            <p class="font-mono-meta mt-1 text-2xl font-bold text-[#143D2B]">{{ $registrations->total() }}</p>
        </div>
        <div class="p-4">
            <p class="font-mono-meta text-[11px] font-bold uppercase text-[#78716C]">Disetujui</p>
            <p class="font-mono-meta mt-1 text-2xl font-bold text-[#143D2B]">{{ $approvedCount }}</p>
        </div>
        <div class="p-4">
            <p class="font-mono-meta text-[11px] font-bold uppercase text-[#78716C]">Sedang Diproses</p>
            <p class="font-mono-meta mt-1 text-2xl font-bold text-[#B45309]">{{ $pendingCount }}</p>
        </div>
        <div class="p-4">
            <p class="font-mono-meta text-[11px] font-bold uppercase text-[#78716C]">Program Tersedia</p>
            <p class="font-mono-meta mt-1 text-2xl font-bold text-[#1C1917]">{{ $programCount }}</p>
        </div>
    </div>
</section>

<div class="mt-8 space-y-6">
    <div class="flex flex-col items-start justify-between gap-4 rounded-md bg-[#143D2B] p-6 text-[#FAF8F4] sm:flex-row sm:items-center">
        <div>
            <p class="text-base font-bold">Belum mendaftar PPDB SMP Negeri 3 Sungai Mandau?</p>
            <p class="mt-0.5 text-sm text-[#F2EFE9]">Masuk atau buat akun pendaftar untuk mengisi formulir calon siswa Kelas VII.</p>
        </div>
        <a href="{{ route('pendaftar.daftar-siswa.create') }}"
           class="shrink-0 rounded bg-[#B45309] px-5 py-2.5 text-sm font-bold text-white transition hover:brightness-95">
            Daftar Sekarang -&gt;
        </a>
    </div>

    <div class="overflow-hidden rounded-md border border-[#DDD8CE] bg-white">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#DDD8CE] bg-[#F2EFE9] px-6 py-4">
            <div>
                <h2 class="text-sm font-bold text-[#1C1917]">
                    @if($selectedJurusan)
                        Peringkat: {{ $selectedJurusan->nama }}
                    @else
                        Peringkat Seluruh Pendaftar
                    @endif
                </h2>
                @if($selectedJurusan && $quota > 0)
                    <p class="mt-0.5 font-mono-meta text-xs text-[#57534E]">Batas kuota penerimaan: {{ $quota }} siswa</p>
                @endif
            </div>
            <span class="font-mono-meta text-xs font-bold text-[#143D2B]">
                {{ $registrations->total() }} pendaftar
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-[#DDD8CE] bg-[#FAF8F4] text-left font-mono-meta text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                        <th class="w-32 px-6 py-3">Peringkat</th>
                        <th class="px-4 py-3">Nama Pendaftar</th>
                        <th class="px-4 py-3">Program</th>
                        <th class="px-4 py-3 text-right">Rata-Rata Nilai</th>
                        <th class="px-6 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DDD8CE]">
                    @forelse($registrations as $index => $item)
                        @php
                            $rank = ($registrations->currentPage() - 1) * $registrations->perPage() + $index + 1;
                            $isWithinQuota = $quota > 0 && $rank <= $quota;
                            $isOutOfQuota = $quota > 0 && $rank > $quota;
                            [$badgeClass, $label] = match($item->status) {
                                'approved' => ['border-[#143D2B] bg-[#F2EFE9] text-[#143D2B]', 'Disetujui'],
                                'rejected' => ['border-rose-300 bg-rose-50 text-rose-800', 'Ditolak'],
                                'revision_requested' => ['border-[#B45309] bg-amber-50 text-[#B45309]', 'Revisi'],
                                default => ['border-[#DDD8CE] bg-[#FAF8F4] text-[#57534E]', 'Menunggu'],
                            };
                        @endphp
                        <tr class="hover:bg-[#FAF8F4]">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <span class="font-mono-meta text-sm font-bold {{ $rank <= 3 ? 'text-[#B45309]' : 'text-[#1C1917]' }}">
                                        #{{ str_pad((string) $rank, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    @if($quota > 0)
                                        <span class="rounded border px-2 py-0.5 font-mono-meta text-[10px] font-bold {{ $isWithinQuota ? 'border-[#143D2B] text-[#143D2B]' : 'border-rose-300 text-rose-700' }}">
                                            {{ $isWithinQuota ? 'Masuk Kuota' : 'Cadangan' }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-bold text-[#1C1917]">{{ $item->nama_lengkap }}</div>
                                <div class="font-mono-meta text-[11px] text-[#78716C]">Daftar: {{ $item->created_at->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-medium text-[#1C1917]">{{ $item->jurusan?->nama ?? '-' }}</div>
                                @if($item->subJurusan)
                                    <div class="text-xs text-[#78716C]">{{ $item->subJurusan->nama }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-right font-mono-meta text-base font-bold text-[#143D2B]">
                                {{ number_format((float) $item->nilai_rata_rata, 2) }}
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <span class="inline-block rounded border px-2.5 py-1 font-mono-meta text-[11px] font-bold {{ $badgeClass }}">
                                    {{ $label }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-[#78716C]">
                                Belum ada data pendaftar PPDB yang masuk pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($registrations->hasPages())
            <div class="border-t border-[#DDD8CE] bg-[#FAF8F4] px-6 py-3">
                {{ $registrations->links() }}
            </div>
        @endif
    </div>

    <div class="rounded-md border border-[#DDD8CE] bg-[#F2EFE9] p-5 text-xs leading-relaxed text-[#57534E]">
        <p class="font-mono-meta font-bold uppercase tracking-wider text-[#143D2B]">Keterangan Seleksi</p>
        <ul class="mt-2 space-y-1">
            <li>1. Nilai rata-rata dihitung dari mata pelajaran Bahasa Indonesia, Matematika, IPA, dan Bahasa Inggris.</li>
            <li>2. Apabila terdapat nilai yang sama, pendaftar yang mengirim formulir lebih awal mendapat peringkat lebih tinggi.</li>
            <li>3. Peringkat bersifat sementara dan keputusan akhir penerimaan merupakan wewenang panitia PPDB SMP Negeri 3 Sungai Mandau.</li>
        </ul>
    </div>
</div>
@endsection
