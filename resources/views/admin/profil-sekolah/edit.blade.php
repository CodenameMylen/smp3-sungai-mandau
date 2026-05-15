@extends('layouts.dashboard')
@section('title', 'Profil Sekolah')
@section('heading', 'Profil Sekolah')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('admin.profil-sekolah.update') }}" enctype="multipart/form-data" class="grid gap-4 rounded-2xl bg-white p-6 shadow-sm lg:grid-cols-2">
@csrf @method('PUT')
<input name="nama_sekolah" value="{{ old('nama_sekolah', $profil?->nama_sekolah) }}" placeholder="Nama Sekolah" class="rounded-lg border-slate-300" required>
<input name="telepon" value="{{ old('telepon', $profil?->telepon) }}" placeholder="Telepon" class="rounded-lg border-slate-300">
<input name="email" value="{{ old('email', $profil?->email) }}" placeholder="Email" class="rounded-lg border-slate-300">
<input name="whatsapp_number" value="{{ old('whatsapp_number', $kontak?->whatsapp_number) }}" placeholder="Nomor WhatsApp CS" class="rounded-lg border-slate-300">
<input name="logo" type="file" class="rounded-lg border-slate-300">
<input name="google_maps_embed" value="{{ old('google_maps_embed', $profil?->google_maps_embed) }}" placeholder="Google Maps Embed" class="rounded-lg border-slate-300">
<textarea name="alamat" class="rounded-lg border-slate-300 lg:col-span-2" placeholder="Alamat">{{ old('alamat', $profil?->alamat) }}</textarea>
<textarea name="visi" class="rounded-lg border-slate-300 lg:col-span-2" placeholder="Visi">{{ old('visi', $profil?->visi) }}</textarea>
<textarea name="misi" class="rounded-lg border-slate-300 lg:col-span-2" placeholder="Misi">{{ old('misi', $profil?->misi) }}</textarea>
<button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-white lg:col-span-2">Simpan Profil</button>
</form>
@endsection
