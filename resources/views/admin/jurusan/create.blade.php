@extends('layouts.dashboard')
@section('title', 'Tambah Jurusan')
@section('heading', 'Tambah Jurusan')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.jurusan.store') }}" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm max-w-2xl">
@csrf
<input name="kode" placeholder="Kode" class="w-full rounded-lg border-slate-300" required>
<input name="nama" placeholder="Nama Jurusan" class="w-full rounded-lg border-slate-300" required>
<textarea name="deskripsi" placeholder="Deskripsi" class="w-full rounded-lg border-slate-300"></textarea>
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Simpan</button>
</form>
@endsection
