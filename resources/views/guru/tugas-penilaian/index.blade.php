@extends('layouts.dashboard')
@section('title', 'Tugas & Penilaian')
@section('heading', 'Tugas & Penilaian')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-5 shadow-sm">
@foreach($items as $item)
<div class="mb-3 rounded-xl border p-3">
    <p>Submission #{{ $item->id }} - Status: {{ $item->status_pengumpulan }}</p>
    <form method="POST" action="{{ route('guru.tugas-penilaian.grade', $item) }}" class="mt-2 flex gap-2">
        @csrf
        <input type="number" name="nilai" step="0.01" placeholder="Nilai" class="rounded-lg border-slate-300" required>
        <input name="catatan_guru" placeholder="Catatan" class="rounded-lg border-slate-300">
        <button class="rounded-lg bg-[var(--color-primary)] px-3 py-2 text-white">Simpan</button>
    </form>
</div>
@endforeach
<div>{{ $items->links() }}</div>
</div>
@endsection
