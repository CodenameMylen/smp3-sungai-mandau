@extends('layouts.dashboard')
@section('title', 'Edit Ekskul')
@section('heading', 'Edit Ekstrakurikuler')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.ekstrakurikuler.update', $item) }}" enctype="multipart/form-data" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
@csrf @method('PUT')
<input name="nama" value="{{ old('nama', $item->nama) }}" class="w-full rounded-lg border-slate-300" required>
<input name="pembina" value="{{ old('pembina', $item->pembina) }}" class="w-full rounded-lg border-slate-300">
<textarea name="deskripsi" class="w-full rounded-lg border-slate-300">{{ old('deskripsi', $item->deskripsi) }}</textarea>
<input name="logo" type="file" class="w-full rounded-lg border-slate-300">
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Perbarui</button>
</form>
@endsection
