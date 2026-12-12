@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="grid items-center md:grid-cols-12">
        <div class="md:col-span-5">
            <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="h-48 w-full object-cover object-center md:h-52">
        </div>
        <div class="p-5 md:col-span-7">
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--color-accent)]">Tahun Pelajaran 2025 / 2026</p>
            <h2 class="mt-1 text-xl font-bold text-[var(--color-primary)]">SMP Negeri 3 Sungai Mandau</h2>
            <p class="mt-2 text-sm text-slate-600">Kecamatan Sungai Mandau, Kabupaten Siak. Kelola data siswa kelas VII, VIII, IX, dewan guru, dan struktur sekolah.</p>
        </div>
    </div>
</div>
<div class="grid gap-4 md:grid-cols-3">
    <div class="rounded-2xl bg-white p-5 shadow-sm">Total Siswa: {{ $totalSiswa }}</div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">Total Guru: {{ $totalGuru }}</div>
    <div class="rounded-2xl bg-white p-5 shadow-sm">Total Jurusan: {{ $totalJurusan }}</div>
</div>
<div class="mt-6 rounded-2xl bg-white p-5 shadow-sm"><canvas id="adminChart"></canvas></div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('adminChart'), {
  type: 'doughnut',
  data: { labels: ['Lunas','Belum Lunas'], datasets: [{ data: [{{ $tagihanStats['lunas'] }}, {{ $tagihanStats['belum_lunas'] }}], backgroundColor: ['#1E3A5F','#C9A84C'] }] },
  options: { animation: { duration: 1200 } }
});
</script>
@endpush
