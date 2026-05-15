@extends('layouts.dashboard')
@section('title', 'Profil Siswa')
@section('heading', 'Profil Saya')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<form method="POST" action="{{ route('siswa.profil.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PATCH')

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
            <ul class="space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 xl:grid-cols-3">
        <div class="surface-card p-5 xl:col-span-1">
            <h2 class="text-base font-bold text-[var(--color-primary)]">Foto Profil</h2>
            <div class="mt-4 flex flex-col items-center">
                <img
                    src="{{ $user->foto_profil ? asset('storage/'.$user->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=1E3A5F&color=fff' }}"
                    alt="Foto Profil"
                    class="h-32 w-32 rounded-full border-4 border-slate-100 object-cover"
                >
                <p class="mt-4 text-sm text-slate-500">Unggah foto format JPG/PNG maksimal 2 MB.</p>
                <input type="file" name="foto_profil" class="mt-3 w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div class="surface-card p-5 xl:col-span-2">
            <h2 class="text-base font-bold text-[var(--color-primary)]">Data Akun</h2>
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Nama Lengkap</label>
                    <input name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-lg border-slate-300" required>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Email</label>
                    <input name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full rounded-lg border-slate-300" required>
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">No. HP Siswa</label>
                    <input name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">No. HP Orang Tua</label>
                    <input name="no_hp_orang_tua" value="{{ old('no_hp_orang_tua', $user->student?->no_hp_orang_tua) }}" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tempat Lahir</label>
                    <input name="tempat_lahir" value="{{ old('tempat_lahir', $user->student?->tempat_lahir) }}" class="w-full rounded-lg border-slate-300">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tanggal Lahir</label>
                    <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', optional($user->student?->tanggal_lahir)->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-300">
                </div>
                <div class="md:col-span-2">
                    <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Alamat Kontak</label>
                    <textarea name="alamat" rows="3" class="w-full rounded-lg border-slate-300">{{ old('alamat', $user->alamat) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="surface-card p-5">
        <h2 class="text-base font-bold text-[var(--color-primary)]">Data Domisili & Orang Tua</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Alamat Rumah Tinggal</label>
                <textarea name="alamat_tinggal" rows="3" class="w-full rounded-lg border-slate-300">{{ old('alamat_tinggal', $user->student?->alamat_tinggal) }}</textarea>
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Nama Ayah</label>
                <input name="nama_ayah" value="{{ old('nama_ayah', $user->student?->nama_ayah) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Pekerjaan Ayah</label>
                <input name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah', $user->student?->pekerjaan_ayah) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tempat Lahir Ayah</label>
                <input name="tempat_lahir_ayah" value="{{ old('tempat_lahir_ayah', $user->student?->tempat_lahir_ayah) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tanggal Lahir Ayah</label>
                <input name="tanggal_lahir_ayah" type="date" value="{{ old('tanggal_lahir_ayah', optional($user->student?->tanggal_lahir_ayah)->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-300">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Nama Ibu</label>
                <input name="nama_ibu" value="{{ old('nama_ibu', $user->student?->nama_ibu) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Pekerjaan Ibu</label>
                <input name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu', $user->student?->pekerjaan_ibu) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tempat Lahir Ibu</label>
                <input name="tempat_lahir_ibu" value="{{ old('tempat_lahir_ibu', $user->student?->tempat_lahir_ibu) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tanggal Lahir Ibu</label>
                <input name="tanggal_lahir_ibu" type="date" value="{{ old('tanggal_lahir_ibu', optional($user->student?->tanggal_lahir_ibu)->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-300">
            </div>

            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Nama Wali (Jika Ada)</label>
                <input name="nama_wali" value="{{ old('nama_wali', $user->student?->nama_wali) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Hubungan Wali</label>
                <input name="hubungan_wali" value="{{ old('hubungan_wali', $user->student?->hubungan_wali) }}" class="w-full rounded-lg border-slate-300">
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">No. HP Wali</label>
                <input name="no_hp_wali" value="{{ old('no_hp_wali', $user->student?->no_hp_wali) }}" class="w-full rounded-lg border-slate-300">
            </div>
        </div>
    </div>

    <div class="surface-card p-5">
        <h2 class="text-base font-bold text-[var(--color-primary)]">Data Akademik</h2>
        <div class="mt-4 grid gap-3 text-sm md:grid-cols-5">
            <div class="rounded-xl bg-slate-50 p-3">
                <p class="text-slate-500">NIS</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $user->student?->nis ?? '-' }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-3">
                <p class="text-slate-500">Nomor Induk Akun</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $user->nomor_induk ?? '-' }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-3">
                <p class="text-slate-500">Jurusan</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $user->student?->jurusan?->nama ?? '-' }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-3">
                <p class="text-slate-500">Sub Jurusan</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $user->student?->subJurusan?->nama ?? '-' }}</p>
            </div>
            <div class="rounded-xl bg-slate-50 p-3">
                <p class="text-slate-500">Kelas</p>
                <p class="mt-1 font-semibold text-slate-900">{{ $user->student?->schoolClass?->nama ?? '-' }}</p>
            </div>
        </div>
    </div>

    <button class="btn-brand rounded-lg bg-[var(--color-primary)] px-5 py-2.5 text-sm font-semibold text-white">
        Simpan Perubahan Profil
    </button>
</form>
@endsection
