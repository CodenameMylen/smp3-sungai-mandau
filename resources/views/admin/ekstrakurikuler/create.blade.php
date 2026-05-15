@extends('layouts.dashboard')
@section('title', 'Tambah Ekskul')
@section('heading', 'Tambah Ekstrakurikuler')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.ekstrakurikuler.store') }}" enctype="multipart/form-data" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
@csrf
<input name="nama" placeholder="Nama Ekskul" class="w-full rounded-lg border-slate-300" required>
<input name="pembina" placeholder="Nama Pembina" class="w-full rounded-lg border-slate-300">
<textarea name="deskripsi" placeholder="Deskripsi" class="w-full rounded-lg border-slate-300"></textarea>
<input name="logo" type="file" class="w-full rounded-lg border-slate-300">
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Simpan</button>
</form>
@endsection
