@extends('layouts.dashboard')
@section('title', 'Tugas Siswa')
@section('heading', 'Tugas')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-5 shadow-sm">
<h3 class="mb-4 font-semibold">Semua Tugas</h3>
@foreach($tasks as $task)
<div class="mb-3 rounded-xl border p-3">
    <p class="font-medium">{{ $task->judul }}</p>
    <form method="POST" action="{{ route('siswa.tugas.submit', $task) }}" enctype="multipart/form-data" class="mt-2 flex gap-2">
        @csrf
        <input type="file" name="file_tugas" class="rounded-lg border-slate-300" required>
        <button class="rounded-lg bg-[var(--color-primary)] px-3 py-2 text-white">Submit</button>
    </form>
</div>
@endforeach
<div>{{ $tasks->links() }}</div>
</div>
@endsection
