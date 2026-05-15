@extends('layouts.dashboard')
@section('title', 'Edit Jurusan')
@section('heading', 'Edit Jurusan')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.jurusan.update', $jurusan) }}" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm max-w-2xl">
@csrf @method('PUT')
<input name="kode" value="{{ old('kode', $jurusan->kode) }}" class="w-full rounded-lg border-slate-300" required>
<input name="nama" value="{{ old('nama', $jurusan->nama) }}" class="w-full rounded-lg border-slate-300" required>
<textarea name="deskripsi" class="w-full rounded-lg border-slate-300">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Perbarui</button>
</form>
@endsection
