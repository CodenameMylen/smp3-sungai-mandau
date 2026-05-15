@extends('layouts.dashboard')
@section('title', 'Detail Siswa')
@section('heading', 'Detail Siswa')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 lg:grid-cols-2">
<div class="rounded-2xl bg-white p-5 shadow-sm">
<p><strong>Nama:</strong> {{ $student->user?->name }}</p>
<p><strong>NIS:</strong> {{ $student->nis }}</p>
<p><strong>Jurusan:</strong> {{ $student->jurusan?->nama }}</p>
</div>
<div class="rounded-2xl bg-white p-5 shadow-sm">
<form method="POST" action="{{ route('admin.siswa.tagihan.store', $student) }}" class="space-y-2">
@csrf
<input name="nama_tagihan" placeholder="Nama Tagihan" class="w-full rounded-lg border-slate-300" required>
<input name="nominal" type="number" placeholder="Nominal" class="w-full rounded-lg border-slate-300" required>
<input name="jatuh_tempo" type="date" class="w-full rounded-lg border-slate-300">
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Tambah Tagihan</button>
</form>
</div>
</div>
@endsection
