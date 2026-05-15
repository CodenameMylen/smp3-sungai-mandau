@extends('layouts.dashboard')
@section('title', 'Edit Kelas')
@section('heading', 'Edit Kelas')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.kelas.update', $item) }}" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm max-w-2xl">
@csrf @method('PUT')
<input name="nama" value="{{ old('nama', $item->nama) }}" class="w-full rounded-lg border-slate-300" required>
<input name="tingkat" type="number" value="{{ old('tingkat', $item->tingkat) }}" class="w-full rounded-lg border-slate-300" required>
<input name="semester" value="{{ old('semester', $item->semester) }}" class="w-full rounded-lg border-slate-300" required>
<input name="tahun_ajaran" value="{{ old('tahun_ajaran', $item->tahun_ajaran) }}" class="w-full rounded-lg border-slate-300" required>
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Perbarui</button>
</form>
@endsection
