@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Admin')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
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
