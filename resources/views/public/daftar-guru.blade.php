@extends('layouts.public')
@section('title', 'Pendaftaran Guru Baru')
@section('content')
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

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Pendaftaran Gagal</p>
                <ul class="list-disc list-inside text-sm text-rose-700 mt-1 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <div class="border-b border-slate-100 pb-4 mb-6">
            <span class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Karir Pendidik</span>
            <h1 class="mt-2 text-2xl font-bold text-[var(--color-primary)]">Form Pendaftaran Guru</h1>
            <p class="text-xs text-slate-500 mt-1">Bergabunglah bersama kami di SMK Adiwiyata. Silakan isi data diri dan berkas lampiran dengan benar.</p>
        </div>

        <form method="POST" action="{{ route('daftar-guru.store') }}" enctype="multipart/form-data" class="grid gap-5 md:grid-cols-2">
            @csrf
            
            <div class="space-y-1">
                <label for="nama_lengkap" class="text-xs font-semibold text-slate-700">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" placeholder="Nama Lengkap beserta Gelar" value="{{ old('nama_lengkap') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="email" class="text-xs font-semibold text-slate-700">Alamat Email</label>
                <input type="email" name="email" id="email" placeholder="contoh@domain.com" value="{{ old('email') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="no_hp" class="text-xs font-semibold text-slate-700">Nomor HP / WhatsApp</label>
                <input type="text" name="no_hp" id="no_hp" placeholder="Contoh: 08123456789" value="{{ old('no_hp') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="keahlian_jurusan" class="text-xs font-semibold text-slate-700">Keahlian / Jurusan Ajar</label>
                <input type="text" name="keahlian_jurusan" id="keahlian_jurusan" placeholder="Contoh: Rekayasa Perangkat Lunak" value="{{ old('keahlian_jurusan') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="nip" class="text-xs font-semibold text-slate-700">NIP (Opsional)</label>
                <input type="text" name="nip" id="nip" placeholder="Nomor Induk Pegawai jika ada" value="{{ old('nip') }}" class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>

            <div class="space-y-1">
                <label for="file_ktp" class="text-xs font-semibold text-slate-700 block mb-1">Upload KTP (JPG/PNG/PDF, Max 2MB)</label>
                <input type="file" name="file_ktp" id="file_ktp" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>

            <div class="space-y-1">
                <label for="file_ijazah" class="text-xs font-semibold text-slate-700 block mb-1">Upload Ijazah Terakhir (JPG/PNG/PDF, Max 4MB)</label>
                <input type="file" name="file_ijazah" id="file_ijazah" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>

            <div class="space-y-1 md:col-span-2">
                <label for="alamat" class="text-xs font-semibold text-slate-700">Alamat Lengkap Rumah</label>
                <textarea name="alamat" id="alamat" rows="3" placeholder="Alamat lengkap tempat tinggal saat ini" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">{{ old('alamat') }}</textarea>
            </div>

            <div class="pt-4 md:col-span-2 border-t border-slate-100">
                <button type="submit" class="w-full md:w-auto rounded-xl bg-[var(--color-primary)] hover:bg-slate-800 px-6 py-3 text-sm font-bold text-white shadow-sm transition">
                    Kirim Formulir Pendaftaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
