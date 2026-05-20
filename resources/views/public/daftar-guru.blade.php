@extends('layouts.public')
@section('title', 'Pendaftaran Guru Baru')
@section('content')
@php
    $isRevision = isset($registration) && $registration->status === 'revision_requested';
@endphp
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Alerts -->
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Pendaftaran Berhasil!</p>
                <p class="text-sm text-emerald-700 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Pendaftaran Gagal</p>
                <ul class="list-disc list-inside text-sm text-rose-700 mt-1 space-y-1">
                    @foreach(isset($errors) ? $errors->all() : [] as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if($isRevision)
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-6 text-amber-800 shadow-sm">
            <h3 class="text-lg font-bold flex items-center gap-2">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                Perlu Revisi Pendaftaran
            </h3>
            <p class="mt-2 text-sm">Admin meminta Anda memperbaiki data pendaftaran. Silakan periksa kembali form di bawah ini dan unggah ulang berkas jika diperlukan.</p>
            <div class="mt-3 rounded-lg bg-white/60 p-4 border border-amber-200/50">
                <p class="text-xs font-bold uppercase tracking-wider opacity-70 mb-1">Catatan Admin:</p>
                <p class="text-sm italic font-medium leading-relaxed">"{{ $registration->catatan }}"</p>
            </div>
        </div>
    @endif

    <div class="rounded-2xl bg-white p-6 md:p-8 shadow-sm border border-slate-100">
        <div class="border-b border-slate-100 pb-4 mb-6 flex justify-between items-start">
            <div>
                <span class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Karir Pendidik</span>
                <h1 class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ $isRevision ? 'Revisi Form Pendaftaran Guru' : 'Form Pendaftaran Guru' }}</h1>
                <p class="text-xs text-slate-500 mt-1">Bergabunglah bersama kami di SMK Adiwiyata. Silakan isi data diri dan berkas lampiran dengan benar.</p>
            </div>
            <a href="{{ route('pendaftar.dashboard') }}" class="text-sm font-semibold text-slate-500 hover:text-[var(--color-primary)]">Kembali</a>
        </div>

        <form method="POST" action="{{ route('pendaftar.daftar-guru.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2">
            @csrf
            
            <div class="space-y-1">
                <label for="nama_lengkap" class="text-xs font-semibold text-slate-700">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Nama Lengkap beserta Gelar" value="{{ old('nama_lengkap', $registration->nama_lengkap ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="email" class="text-xs font-semibold text-slate-700">Alamat Email</label>
                <input type="email" name="email" id="email" placeholder="contoh@domain.com" value="{{ old('email', $registration->email ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="no_hp" class="text-xs font-semibold text-slate-700">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" id="no_hp" placeholder="Contoh: 08123456789" value="{{ old('no_hp', $registration->no_hp ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="keahlian_jurusan" class="text-xs font-semibold text-slate-700">Keahlian / Jurusan Ajar</label>
                <input type="text" name="keahlian_jurusan" id="keahlian_jurusan" placeholder="Contoh: Rekayasa Perangkat Lunak" value="{{ old('keahlian_jurusan', $registration->keahlian_jurusan ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="nip" class="text-xs font-semibold text-slate-700">NIP (Opsional)</label>
                <input type="text" name="nip" id="nip" placeholder="Nomor Induk Pegawai jika ada" value="{{ old('nip', $registration->nip ?? '') }}" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1 md:col-span-2">
                <label for="alamat" class="text-xs font-semibold text-slate-700">Alamat Lengkap Rumah</label>
                <textarea name="alamat" id="alamat" rows="3" placeholder="Alamat lengkap tempat tinggal saat ini" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">{{ old('alamat', $registration->alamat ?? '') }}</textarea>
            </div>

            @if($isRevision)
            <div class="md:col-span-2 mt-2">
                <p class="text-xs text-amber-700 bg-amber-50 p-3 rounded-lg border border-amber-200">Kosongkan file di bawah ini jika tidak ingin mengubah berkas yang sudah diunggah sebelumnya.</p>
            </div>
            @endif

            <div class="space-y-1">
                <label for="file_ktp" class="text-xs font-semibold text-slate-700 block mb-1">Upload KTP (JPG/PNG/PDF)</label>
                <input type="file" name="file_ktp" id="file_ktp" {{ !isset($registration) ? 'required' : '' }} class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                @if(isset($registration) && $registration->file_ktp)
                    <p class="mt-2 text-xs text-emerald-600 font-medium">✓ Sudah diunggah</p>
                @endif
            </div>

            <div class="space-y-1">
                <label for="file_ijazah" class="text-xs font-semibold text-slate-700 block mb-1">Upload Ijazah Terakhir (JPG/PNG/PDF)</label>
                <input type="file" name="file_ijazah" id="file_ijazah" {{ !isset($registration) ? 'required' : '' }} class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                @if(isset($registration) && $registration->file_ijazah)
                    <p class="mt-2 text-xs text-emerald-600 font-medium">✓ Sudah diunggah</p>
                @endif
            </div>

            <div class="pt-4 md:col-span-2 border-t border-slate-100">
                <button type="submit" class="w-full md:w-auto rounded-xl bg-[var(--color-primary)] hover:bg-slate-800 px-6 py-3 text-sm font-bold text-white shadow-sm transition">
                    {{ $isRevision ? 'Kirim Ulang Pendaftaran' : 'Kirim Formulir Pendaftaran' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
