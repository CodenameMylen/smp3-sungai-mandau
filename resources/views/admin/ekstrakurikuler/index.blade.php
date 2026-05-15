@extends('layouts.dashboard')
@section('title', 'Ekstrakurikuler')
@section('heading', 'Ekstrakurikuler')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<a href="{{ route('admin.ekstrakurikuler.create') }}" class="mb-4 inline-block rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white">Tambah Ekskul</a>
<div class="rounded-2xl bg-white p-5 shadow-sm">
@foreach($items as $item)
<div class="border-b py-2 flex justify-between"><span>{{ $item->nama }}</span><div class="flex gap-2"><a href="{{ route('admin.ekstrakurikuler.edit', $item) }}" class="text-sm text-[var(--color-primary)]">Edit</a><form method="POST" action="{{ route('admin.ekstrakurikuler.destroy', $item) }}">@csrf @method('DELETE')<button class="text-sm text-red-600">Hapus</button></form></div></div>
@endforeach
<div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
