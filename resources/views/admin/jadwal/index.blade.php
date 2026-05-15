@extends('layouts.dashboard')
@section('title', 'Jadwal')
@section('heading', 'Jadwal')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 lg:grid-cols-2">
<div class="rounded-2xl bg-white p-5 shadow-sm">
<form method="POST" action="{{ route('admin.jadwal.store') }}" class="space-y-2">
@csrf
<input name="teacher_subject_class_id" placeholder="ID Kelas Mapel" class="w-full rounded-lg border-slate-300" required>
<input name="hari_ke" type="number" min="1" max="7" placeholder="Hari Ke" class="w-full rounded-lg border-slate-300" required>
<input name="jam_mulai" type="time" class="w-full rounded-lg border-slate-300" required>
<input name="jam_selesai" type="time" class="w-full rounded-lg border-slate-300" required>
<input name="ruangan" placeholder="Ruangan" class="w-full rounded-lg border-slate-300">
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Simpan Jadwal</button>
</form>
</div>
<div class="rounded-2xl bg-white p-5 shadow-sm">@foreach($items as $item)<div class="border-b py-2 text-sm">Jadwal #{{ $item->id }} - Hari {{ $item->hari_ke }}</div>@endforeach<div class="mt-4">{{ $items->links() }}</div></div>
</div>
@endsection
