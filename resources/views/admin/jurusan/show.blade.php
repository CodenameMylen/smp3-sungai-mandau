@extends('layouts.dashboard')
@section('title', 'Detail Jurusan')
@section('heading', 'Detail Jurusan')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm">
<h2 class="font-semibold">{{ $jurusan->nama }}</h2>
<ul class="mt-3 list-disc pl-5 text-sm text-slate-600">
@foreach($jurusan->subJurusans as $sub)
<li>{{ $sub->kode }} {{ $sub->nama }}</li>
@endforeach
</ul>
</div>
@endsection
