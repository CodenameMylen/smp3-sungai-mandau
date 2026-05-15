@extends('layouts.public')
@section('title', 'Berita')
@section('content')
<h1 class="text-2xl font-semibold text-[var(--color-primary)]">Berita</h1>
<div class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
@foreach($berita as $item)
    <div class="card-hover rounded-2xl bg-white p-5 shadow-sm">
        <h2 class="font-semibold">{{ $item->judul }}</h2>
        <p class="mt-2 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($item->ringkasan, 120) }}</p>
    </div>
@endforeach
</div>
<div class="mt-4">{{ $berita->links() }}</div>
@endsection
