@extends('layouts.dashboard')
@section('title', 'Pencapaian Siswa')
@section('heading', 'Laporan Pencapaian Siswa')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 lg:grid-cols-2">
<form method="POST" action="{{ route('admin.pencapaian.store') }}" class="space-y-2 rounded-2xl bg-white p-5 shadow-sm">
@csrf
<input name="student_id" placeholder="ID Siswa" class="w-full rounded-lg border-slate-300" required>
<input name="bidang" placeholder="Bidang" class="w-full rounded-lg border-slate-300" required>
<input name="judul" placeholder="Judul" class="w-full rounded-lg border-slate-300" required>
<textarea name="deskripsi" placeholder="Deskripsi" class="w-full rounded-lg border-slate-300" required></textarea>
<select name="tingkat" class="w-full rounded-lg border-slate-300"><option value="sekolah">Sekolah</option><option value="kota">Kota</option><option value="provinsi">Provinsi</option><option value="nasional">Nasional</option></select>
<input type="date" name="tanggal" class="w-full rounded-lg border-slate-300">
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Simpan</button>
</form>
<div class="rounded-2xl bg-white p-5 shadow-sm">@foreach($items as $item)<div class="border-b py-2">{{ $item->judul }} - {{ $item->tingkat }}</div>@endforeach<div class="mt-4">{{ $items->links() }}</div></div>
</div>
@endsection
