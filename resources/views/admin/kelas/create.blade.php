@extends('layouts.dashboard')
@section('title', 'Tambah Kelas')
@section('heading', 'Tambah Kelas')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.kelas.store') }}" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm max-w-2xl">
@csrf
<input name="nama" placeholder="Nama Kelas" class="w-full rounded-lg border-slate-300" required>
<input name="tingkat" type="number" placeholder="Tingkat" class="w-full rounded-lg border-slate-300" required>
<input name="semester" placeholder="Semester" class="w-full rounded-lg border-slate-300" required>
<input name="tahun_ajaran" placeholder="Tahun Ajaran" class="w-full rounded-lg border-slate-300" required>
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Simpan</button>
</form>
@endsection
