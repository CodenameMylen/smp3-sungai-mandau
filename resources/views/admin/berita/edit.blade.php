@extends('layouts.dashboard')
@section('title', 'Edit Berita')
@section('heading', 'Edit Berita')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.berita.update', $item) }}" enctype="multipart/form-data" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">
@csrf @method('PUT')
<input name="judul" value="{{ old('judul', $item->judul) }}" class="w-full rounded-lg border-slate-300" required>
<textarea name="ringkasan" class="w-full rounded-lg border-slate-300">{{ old('ringkasan', $item->ringkasan) }}</textarea>
<textarea name="konten" class="w-full rounded-lg border-slate-300" required>{{ old('konten', $item->konten) }}</textarea>
<input name="gambar" type="file" class="w-full rounded-lg border-slate-300">
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Perbarui</button>
</form>
@endsection
