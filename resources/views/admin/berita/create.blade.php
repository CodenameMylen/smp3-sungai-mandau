@extends('layouts.dashboard')
@section('title', 'Tambah Berita')
@section('heading', 'Tambah Berita')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
@csrf
<input name="judul" placeholder="Judul" class="w-full rounded-lg border-slate-300" required>
<textarea name="ringkasan" placeholder="Ringkasan" class="w-full rounded-lg border-slate-300"></textarea>
<textarea name="konten" placeholder="Konten" class="w-full rounded-lg border-slate-300" required></textarea>
<input name="gambar" type="file" class="w-full rounded-lg border-slate-300">
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Simpan</button>
</form>
@endsection
