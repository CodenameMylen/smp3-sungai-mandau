@extends('layouts.dashboard')
@section('title', 'Detail Kelas')
@section('heading', 'Detail Kelas')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-6 shadow-sm">
    <p><strong>Kelas:</strong> {{ $item->nama }}</p>
    <p><strong>Tingkat:</strong> {{ $item->tingkat }}</p>
    <p><strong>Semester:</strong> {{ $item->semester }}</p>
    <p><strong>Tahun Ajaran:</strong> {{ $item->tahun_ajaran }}</p>
</div>
@endsection
