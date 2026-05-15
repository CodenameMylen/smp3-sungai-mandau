@extends('layouts.dashboard')
@section('title', 'Detail Berita')
@section('heading', 'Detail Berita')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm"><h2 class="font-semibold">{{ $item->judul }}</h2><p class="mt-3 text-slate-700">{{ $item->konten }}</p></div>
@endsection
