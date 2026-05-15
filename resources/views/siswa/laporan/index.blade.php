@extends('layouts.dashboard')
@section('title', 'Laporan Pencapaian')
@section('heading', 'Laporan Pencapaian')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 md:grid-cols-4">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Rata-rata Nilai</p>
        <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ number_format($academicSummary['rata_nilai'], 2, ',', '.') }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Kehadiran</p>
        <p class="mt-2 text-2xl font-bold text-emerald-700">{{ number_format($attendanceSummary['persentase_hadir'], 2, ',', '.') }}%</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Nilai Tugas</p>
        <p class="mt-2 text-2xl font-bold text-slate-900">{{ number_format($taskSummary['rata_nilai_tugas'], 2, ',', '.') }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Pencapaian</p>
        <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ $achievementSummary['total'] }}</p>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="surface-card p-5 xl:col-span-2">
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Ringkasan Akademik</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Mata Pelajaran Dinilai</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $academicSummary['jumlah_mapel'] }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Tugas Sudah Dinilai</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $taskSummary['tugas_dinilai'] }} / {{ $taskSummary['total_tugas'] }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Nilai Tertinggi</p>
                <p class="mt-1 text-base font-semibold text-emerald-700">
                    @if($academicSummary['nilai_tertinggi'])
                        {{ number_format($academicSummary['nilai_tertinggi']->nilai_akhir, 2, ',', '.') }} ({{ $academicSummary['nilai_tertinggi']->nama_mapel }})
                    @else
                        -
                    @endif
                </p>
            </div>
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Nilai Terendah</p>
                <p class="mt-1 text-base font-semibold text-amber-700">
                    @if($academicSummary['nilai_terendah'])
                        {{ number_format($academicSummary['nilai_terendah']->nilai_akhir, 2, ',', '.') }} ({{ $academicSummary['nilai_terendah']->nama_mapel }})
                    @else
                        -
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="surface-card p-5">
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Ringkasan Kehadiran</h2>
        <div class="mt-4 space-y-3 text-sm">
            <div class="flex items-center justify-between rounded-lg bg-slate-50 px-3 py-2">
                <span>Total Sesi</span>
                <span class="font-semibold">{{ $attendanceSummary['total_absensi'] }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-emerald-50 px-3 py-2">
                <span>Hadir</span>
                <span class="font-semibold text-emerald-700">{{ $attendanceSummary['hadir'] }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-amber-50 px-3 py-2">
                <span>Izin</span>
                <span class="font-semibold text-amber-700">{{ $attendanceSummary['izin'] }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-cyan-50 px-3 py-2">
                <span>Sakit</span>
                <span class="font-semibold text-cyan-700">{{ $attendanceSummary['sakit'] }}</span>
            </div>
            <div class="flex items-center justify-between rounded-lg bg-rose-50 px-3 py-2">
                <span>Alfa</span>
                <span class="font-semibold text-rose-700">{{ $attendanceSummary['alfa'] }}</span>
            </div>
        </div>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h2 class="text-lg font-bold text-[var(--color-primary)]">Distribusi Pencapaian</h2>
    <div class="mt-4 grid gap-3 text-sm md:grid-cols-4">
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-slate-500">Tingkat Sekolah</p>
            <p class="mt-1 text-xl font-bold text-slate-900">{{ $achievementSummary['sekolah'] }}</p>
        </div>
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-slate-500">Tingkat Kota</p>
            <p class="mt-1 text-xl font-bold text-slate-900">{{ $achievementSummary['kota'] }}</p>
        </div>
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-slate-500">Tingkat Provinsi</p>
            <p class="mt-1 text-xl font-bold text-slate-900">{{ $achievementSummary['provinsi'] }}</p>
        </div>
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-slate-500">Tingkat Nasional</p>
            <p class="mt-1 text-xl font-bold text-slate-900">{{ $achievementSummary['nasional'] }}</p>
        </div>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h2 class="text-lg font-bold text-[var(--color-primary)]">Riwayat Laporan Pencapaian</h2>
    <div class="mt-4 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="pb-3">Tanggal</th>
                    <th class="pb-3">Bidang</th>
                    <th class="pb-3">Judul</th>
                    <th class="pb-3">Tingkat</th>
                    <th class="pb-3">Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="border-t border-slate-200">
                        <td class="py-3 text-slate-700">{{ optional($item->tanggal)->format('d M Y') ?? '-' }}</td>
                        <td class="py-3 font-medium text-slate-900">{{ $item->bidang }}</td>
                        <td class="py-3 text-slate-700">{{ $item->judul }}</td>
                        <td class="py-3">
                            <span class="rounded-full bg-[var(--color-primary)]/10 px-2.5 py-1 text-xs font-semibold text-[var(--color-primary)]">
                                {{ ucfirst($item->tingkat) }}
                            </span>
                        </td>
                        <td class="py-3 text-slate-700">{{ $item->deskripsi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-slate-500">Belum ada data pencapaian yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>

<div class="surface-card mt-6 p-5">
    <h2 class="text-lg font-bold text-[var(--color-primary)]">Prestasi yang Pernah Diraih</h2>
    <p class="mt-1 text-sm text-slate-600">Daftar prestasi siswa berdasarkan data pencapaian yang sudah tercatat.</p>

    @if($prestasiItems->isNotEmpty())
        <div class="mt-4 grid gap-3 md:grid-cols-3">
            @foreach($prestasiTerbaru as $index => $prestasi)
                <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-amber-700">Prestasi {{ $index + 1 }}</p>
                    <p class="mt-2 text-sm font-bold text-slate-900">{{ $prestasi->judul }}</p>
                    <p class="mt-1 text-xs text-slate-600">{{ $prestasi->bidang }} | {{ ucfirst($prestasi->tingkat) }}</p>
                    <p class="mt-2 text-xs text-slate-500">{{ optional($prestasi->tanggal)->format('d M Y') ?? '-' }}</p>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-5 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="pb-3">No</th>
                    <th class="pb-3">Prestasi</th>
                    <th class="pb-3">Bidang</th>
                    <th class="pb-3">Tingkat</th>
                    <th class="pb-3">Tanggal</th>
                    <th class="pb-3">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($prestasiItems as $prestasi)
                    <tr class="border-t border-slate-200">
                        <td class="py-3 text-slate-700">{{ $loop->iteration }}</td>
                        <td class="py-3 font-medium text-slate-900">{{ $prestasi->judul }}</td>
                        <td class="py-3 text-slate-700">{{ $prestasi->bidang }}</td>
                        <td class="py-3">
                            <span class="rounded-full bg-[var(--color-primary)]/10 px-2.5 py-1 text-xs font-semibold text-[var(--color-primary)]">
                                {{ ucfirst($prestasi->tingkat) }}
                            </span>
                        </td>
                        <td class="py-3 text-slate-700">{{ optional($prestasi->tanggal)->format('d M Y') ?? '-' }}</td>
                        <td class="py-3 text-slate-700">{{ $prestasi->deskripsi }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-slate-500">Belum ada daftar prestasi yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
