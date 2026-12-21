@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('heading', 'Dashboard Akademik • TP 2025/2026')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="mb-6 overflow-hidden rounded-md border border-[#DDD8CE] bg-white">
    <div class="grid items-center md:grid-cols-12">
        <div class="md:col-span-5">
            <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="h-48 w-full object-cover object-center md:h-52">
        </div>
        <div class="p-6 md:col-span-7">
            <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Dewan Guru & Staf • Kec. Sungai Mandau</p>
            <h2 class="mt-2 text-2xl font-bold text-[#143D2B]">SMP Negeri 3 Sungai Mandau</h2>
            <p class="mt-2 text-sm text-[#57534E]">Ringkasan operasional akademik Tahun Pelajaran 2025/2026: kelola {{ $totalSiswa }} peserta didik aktif pada Kelas VII, VIII, IX serta {{ $totalGuru }} dewan guru & staf.</p>
        </div>
    </div>
</div>

<div class="mb-6 grid divide-y divide-[#DDD8CE] rounded-md border border-[#DDD8CE] bg-white md:grid-cols-3 md:divide-x md:divide-y-0">
    <div class="p-5">
        <p class="font-mono-meta text-[11px] font-bold uppercase text-[#78716C]">Total Peserta Didik</p>
        <p class="font-mono-meta mt-1 text-3xl font-bold text-[#143D2B]">{{ $totalSiswa }}</p>
        <p class="mt-1 text-xs text-[#57534E]">Kelas VII, VIII, dan IX</p>
    </div>
    <div class="p-5">
        <p class="font-mono-meta text-[11px] font-bold uppercase text-[#78716C]">Dewan Guru & Staf</p>
        <p class="font-mono-meta mt-1 text-3xl font-bold text-[#143D2B]">{{ $totalGuru }}</p>
        <p class="mt-1 text-xs text-[#57534E]">Struktur Organisasi Aktif</p>
    </div>
    <div class="p-5">
        <p class="font-mono-meta text-[11px] font-bold uppercase text-[#78716C]">Program Akademik</p>
        <p class="font-mono-meta mt-1 text-3xl font-bold text-[#143D2B]">{{ $totalJurusan }}</p>
        <p class="mt-1 text-xs text-[#57534E]">Kurikulum Merdeka SMP</p>
    </div>
</div>

<div class="rounded-md border border-[#DDD8CE] bg-white p-6">
    <h3 class="font-mono-meta mb-4 text-xs font-bold uppercase tracking-[0.12em] text-[#B45309]">Status Tagihan Sekolah</h3>
    <div class="h-64 max-w-sm">
        <canvas id="adminChart"></canvas>
    </div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('adminChart'), {
  type: 'doughnut',
  data: { labels: ['Lunas','Belum Lunas'], datasets: [{ data: [{{ $tagihanStats['lunas'] }}, {{ $tagihanStats['belum_lunas'] }}], backgroundColor: ['#143D2B','#B45309'] }] },
  options: { maintainAspectRatio: false, animation: { duration: 900 } }
});
</script>
@endpush
