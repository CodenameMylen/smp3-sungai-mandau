@extends('layouts.dashboard')
@section('title', 'Manajemen Siswa')
@section('heading', 'Manajemen Siswa')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-5 shadow-sm">
@foreach($items as $item)
<div class="border-b py-2"><a href="{{ route('admin.siswa.show', $item) }}" class="font-semibold text-[var(--color-primary)]">{{ $item->user?->name }}</a></div>
@endforeach
<div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
