@extends('layouts.dashboard')
@section('title', 'Detail Ekskul')
@section('heading', 'Detail Ekstrakurikuler')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm"><h2 class="font-semibold">{{ $item->nama }}</h2><p class="mt-3 text-slate-700">{{ $item->deskripsi }}</p></div>
@endsection
