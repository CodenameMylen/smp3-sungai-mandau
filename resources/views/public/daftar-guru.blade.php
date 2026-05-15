@extends('layouts.public')
@section('title', 'Daftar Guru')
@section('content')
<h1 class="mb-4 text-2xl font-semibold text-[var(--color-primary)]">Form Pendaftaran Guru</h1>
<form method="POST" action="{{ route('daftar-guru.store') }}" enctype="multipart/form-data" class="grid gap-4 rounded-2xl bg-white p-6 shadow-sm lg:grid-cols-2">
    @csrf
    <input name="nama_lengkap" placeholder="Nama Lengkap" class="rounded-lg border-slate-300" required>
    <input name="email" type="email" placeholder="Email" class="rounded-lg border-slate-300" required>
    <input name="no_hp" placeholder="No HP" class="rounded-lg border-slate-300" required>
    <input name="keahlian_jurusan" placeholder="Keahlian/Jurusan" class="rounded-lg border-slate-300" required>
    <input name="nip" placeholder="NIP (opsional)" class="rounded-lg border-slate-300">
    <input name="file_ktp" type="file" class="rounded-lg border-slate-300" required>
    <input name="file_ijazah" type="file" class="rounded-lg border-slate-300" required>
    <textarea name="alamat" placeholder="Alamat" class="rounded-lg border-slate-300 lg:col-span-2" required></textarea>
    <button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 font-semibold text-white lg:col-span-2">Kirim Pendaftaran</button>
</form>
@endsection
