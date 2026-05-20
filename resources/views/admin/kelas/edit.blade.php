@extends('layouts.dashboard')
@section('title', 'Edit Kelas')
@section('heading', 'Edit Kelas')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-[var(--color-primary)]">Edit Kelas: {{ $item->nama }}</h1>
            <p class="text-xs text-slate-500 mt-1">Perbarui data kelas akademik, wali kelas, peminatan jurusan, dan semester kelas.</p>
        </div>
        <a href="{{ route('admin.kelas.index') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-600 shadow-sm hover:bg-slate-50 transition">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    <!-- Alert Errors -->
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm">
            <p class="font-semibold text-sm">Terjadi kesalahan input:</p>
            <ul class="list-disc list-inside text-xs text-rose-700 mt-1 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.kelas.update', $item) }}" class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100 space-y-6">
        @csrf
        @method('PUT')
        
        <div class="grid gap-6 md:grid-cols-2">
            <!-- Nama Kelas -->
            <div class="space-y-1.5 md:col-span-2">
                <label for="nama" class="text-xs font-bold text-slate-700 uppercase tracking-wide">Nama Kelas</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $item->nama) }}" placeholder="Contoh: X TJKT C" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                <p class="text-[10px] text-slate-400">Gunakan format standar seperti 'X TJKT C' atau 'XI PPLG A'.</p>
            </div>

            <!-- Tingkat -->
            <div class="space-y-1.5">
                <label for="tingkat" class="text-xs font-bold text-slate-700 uppercase tracking-wide">Tingkat / Grade</label>
                <select name="tingkat" id="tingkat" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    <option value="1" @selected(old('tingkat', $item->tingkat) == 1)>Tingkat X (Sepuluh)</option>
                    <option value="2" @selected(old('tingkat', $item->tingkat) == 2)>Tingkat XI (Sebelas)</option>
                    <option value="3" @selected(old('tingkat', $item->tingkat) == 3)>Tingkat XII (Duabelas)</option>
                </select>
                <p class="text-[10px] text-emerald-600 font-semibold mt-1">
                    * Catatan: Menambahkan/mengubah jumlah kelas di Tingkat X akan otomatis menyesuaikan kuota PPDB jurusan terkait (1 kelas = 48 siswa).
                </p>
            </div>

            <!-- Wali Kelas -->
            <div class="space-y-1.5">
                <label for="wali_kelas_id" class="text-xs font-bold text-slate-700 uppercase tracking-wide">Wali Kelas</label>
                <select name="wali_kelas_id" id="wali_kelas_id"
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    <option value="">-- Pilih Wali Kelas --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" @selected(old('wali_kelas_id', $item->wali_kelas_id) == $teacher->id)>
                            {{ $teacher->user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Jurusan -->
            <div class="space-y-1.5">
                <label for="jurusan_id" class="text-xs font-bold text-slate-700 uppercase tracking-wide">Jurusan Utama</label>
                <select name="jurusan_id" id="jurusan_id"
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected(old('jurusan_id', $item->jurusan_id) == $jurusan->id)>
                            {{ $jurusan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Sub Jurusan -->
            <div class="space-y-1.5">
                <label for="sub_jurusan_id" class="text-xs font-bold text-slate-700 uppercase tracking-wide">Konsentrasi Keahlian (Sub-Jurusan)</label>
                <select name="sub_jurusan_id" id="sub_jurusan_id"
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    <option value="">-- Pilih Sub-Jurusan --</option>
                    @foreach($subJurusans as $sub)
                        <option value="{{ $sub->id }}" @selected(old('sub_jurusan_id', $item->sub_jurusan_id) == $sub->id)>
                            [{{ $sub->jurusan?->kode }}] {{ $sub->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Semester -->
            <div class="space-y-1.5">
                <label for="semester" class="text-xs font-bold text-slate-700 uppercase tracking-wide">Semester</label>
                <select name="semester" id="semester" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    <option value="ganjil" @selected(old('semester', $item->semester) === 'ganjil')>Ganjil</option>
                    <option value="genap" @selected(old('semester', $item->semester) === 'genap')>Genap</option>
                </select>
            </div>

            <!-- Tahun Ajaran -->
            <div class="space-y-1.5">
                <label for="tahun_ajaran" class="text-xs font-bold text-slate-700 uppercase tracking-wide">Tahun Pelajaran</label>
                <input type="text" name="tahun_ajaran" id="tahun_ajaran" value="{{ old('tahun_ajaran', $item->tahun_ajaran) }}" placeholder="Contoh: 2025/2026" required
                    class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <button type="submit" class="rounded-xl bg-[var(--color-primary)] hover:bg-slate-800 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition">
                Perbarui Kelas
            </button>
            <a href="{{ route('admin.kelas.index') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
