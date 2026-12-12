@extends('layouts.dashboard')
@section('title', 'Dashboard Siswa')
@section('heading', 'Dashboard Siswa')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="grid items-center md:grid-cols-12">
        <div class="md:col-span-5">
            <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="h-48 w-full object-cover object-center md:h-52">
        </div>
        <div class="p-5 md:col-span-7">
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--color-accent)]">SMP Negeri 3 Sungai Mandau</p>
            <h2 class="mt-1 text-xl font-bold text-[var(--color-primary)]">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="mt-2 text-sm text-slate-600">Pantau jadwal pelajaran, absensi, tugas, dan informasi akademik Tahun Pelajaran 2025 / 2026.</p>
        </div>
    </div>
</div>
<div class="grid gap-4 md:grid-cols-3">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Jadwal</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ count($jadwalHariIni) }}</p>
        <p class="mt-1 text-sm text-slate-600">Jadwal hari ini</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tugas</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $tugasPending }}</p>
        <p class="mt-1 text-sm text-slate-600">Tugas belum dinilai</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tagihan Aktif</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $tagihanPending }}</p>
        <p class="mt-1 text-sm text-slate-600">Tagihan belum lunas/cicilan</p>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Jadwal Tersedia Hari Ini</h2>
        <a href="{{ route('siswa.jadwal.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat Jadwal</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="pb-3">Jam</th>
                    <th class="pb-3">Mata Pelajaran</th>
                    <th class="pb-3">Guru</th>
                    <th class="pb-3">Ruangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwalHariIni as $jadwal)
                    <tr class="border-t border-slate-200">
                        <td class="py-3 font-medium text-slate-900">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                        <td class="py-3 text-slate-700">{{ $jadwal->nama_mapel }}</td>
                        <td class="py-3 text-slate-700">{{ $jadwal->nama_guru }}</td>
                        <td class="py-3 text-slate-700">{{ $jadwal->ruangan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-slate-500">Belum ada jadwal belajar untuk hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-3">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Tagihan</p>
        <p class="mt-2 text-xl font-bold text-slate-900">Rp. {{ number_format($tagihanSummary['total'], 0, ',', '.') }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Sudah Terbayar</p>
        <p class="mt-2 text-xl font-bold text-emerald-700">Rp. {{ number_format($tagihanSummary['terbayar'], 0, ',', '.') }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Sisa Tagihan</p>
        <p class="mt-2 text-xl font-bold text-rose-700">Rp. {{ number_format($tagihanSummary['sisa'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="surface-card p-5 xl:col-span-2">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-[var(--color-primary)]">Grafik Peningkatan Nilai Kelas</h2>
                <p class="text-sm text-slate-600">Perbandingan nilai akhir Anda dengan rata-rata kelas per mata pelajaran.</p>
            </div>
        </div>
        @if (count($chartLabels) > 0)
            <canvas id="nilaiKelasChart" height="105"></canvas>
        @else
            <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8 text-center text-sm text-slate-500">
                Data nilai belum tersedia.
            </div>
        @endif
    </div>
    <div class="surface-card p-5">
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Riwayat Pembayaran</h2>
        <p class="mt-3 text-sm text-slate-600">Transaksi: <span class="font-semibold text-slate-900">{{ $pembayaranSummary['total_transaksi'] }}</span></p>
        <p class="mt-2 text-sm text-slate-600">Total terbayar: <span class="font-semibold text-emerald-700">Rp. {{ number_format($pembayaranSummary['total_nominal'], 0, ',', '.') }}</span></p>
        <a href="{{ route('siswa.tagihan.riwayat') }}" class="btn-brand mt-5 inline-flex w-full items-center justify-center rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">
            Lihat Riwayat Pembayaran
        </a>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Tagihan Terbaru</h2>
        <a href="{{ route('siswa.tagihan.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="pb-3">Tagihan</th>
                    <th class="pb-3">Nominal</th>
                    <th class="pb-3">Terbayar</th>
                    <th class="pb-3">Jatuh Tempo</th>
                    <th class="pb-3">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($billTerbaru as $bill)
                    <tr class="border-t border-slate-200">
                        <td class="py-3 font-medium text-slate-900">{{ $bill->nama_tagihan }}</td>
                        <td class="py-3 text-slate-700">Rp. {{ number_format($bill->nominal, 0, ',', '.') }}</td>
                        <td class="py-3 text-slate-700">Rp. {{ number_format($bill->total_terbayar, 0, ',', '.') }}</td>
                        <td class="py-3 text-slate-700">{{ optional($bill->jatuh_tempo)->format('d M Y') ?? '-' }}</td>
                        <td class="py-3">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold
                                {{ $bill->status === 'lunas' ? 'bg-emerald-100 text-emerald-700' : ($bill->status === 'cicilan' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                                {{ str_replace('_', ' ', ucfirst($bill->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-slate-500">Belum ada data tagihan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
@push('scripts')
@if (count($chartLabels) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('nilaiKelasChart'), {
    type: 'line',
    data: {
        labels: @json($chartLabels),
        datasets: [
            {
                label: 'Nilai Siswa',
                data: @json($chartNilaiSiswa),
                borderColor: '#1E3A5F',
                backgroundColor: 'rgba(30, 58, 95, 0.15)',
                borderWidth: 3,
                fill: false,
                tension: 0.35
            },
            {
                label: 'Rata-rata Kelas',
                data: @json($chartNilaiKelas),
                borderColor: '#C9A84C',
                backgroundColor: 'rgba(201, 168, 76, 0.15)',
                borderWidth: 3,
                fill: false,
                tension: 0.35
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        },
        animation: {
            duration: 1200
        },
        scales: {
            y: {
                min: 0,
                max: 100
            }
        }
    }
});
</script>
@endif
@endpush
