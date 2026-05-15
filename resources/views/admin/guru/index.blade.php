@extends('layouts.dashboard')
@section('title', 'Manajemen Guru')
@section('heading', 'Manajemen Guru')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-5 shadow-sm">
@foreach($items as $item)
<div class="mb-4 rounded-2xl border border-slate-200 bg-slate-50/60 p-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-lg font-semibold text-slate-900">{{ $item->user?->name }}</p>
            <p class="text-sm text-slate-600">NIG: {{ $item->nig }} | Jurusan: {{ $item->jurusan?->nama ?? '-' }}</p>
            <p class="mt-1 text-sm text-slate-600">Jabatan saat ini: {{ $item->jabatan_struktural ?? 'Belum diatur' }}</p>
        </div>
        @if($item->is_kepala_jurusan)
            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Kepala Jurusan</span>
        @endif
    </div>

    <div class="mt-4 grid gap-4 xl:grid-cols-2">
        <form method="POST" action="{{ route('admin.guru.assign', $item) }}" class="rounded-xl border border-slate-200 bg-white p-4">
            @csrf
            <p class="mb-3 text-sm font-semibold text-slate-700">Assign Kelas Mapel</p>
            <div class="grid gap-2 lg:grid-cols-2">
                <input name="subject_id" placeholder="ID Mapel" class="rounded-lg border-slate-300" required>
                <input name="school_class_id" placeholder="ID Kelas" class="rounded-lg border-slate-300" required>
                <input name="semester" placeholder="Semester" class="rounded-lg border-slate-300" required>
                <input name="tahun_ajaran" placeholder="Tahun Ajaran" class="rounded-lg border-slate-300" required>
            </div>
            <button class="mt-3 rounded-lg bg-[var(--color-primary)] px-3 py-2 text-white">Simpan Assign</button>
        </form>

        <form method="POST" action="{{ route('admin.guru.struktur.update', $item) }}" class="rounded-xl border border-slate-200 bg-white p-4">
            @csrf
            @method('PATCH')
            <p class="mb-3 text-sm font-semibold text-slate-700">Atur Struktur Organisasi</p>
            <div class="grid gap-2">
                <select name="jabatan_struktural" class="rounded-lg border-slate-300">
                    <option value="">Pilih jabatan struktural</option>
                    @foreach($jabatanOptions as $jabatan)
                        <option value="{{ $jabatan }}" @selected($item->jabatan_struktural === $jabatan)>{{ $jabatan }}</option>
                    @endforeach
                </select>
                <input type="number" name="urutan_struktur" min="1" max="999" value="{{ $item->urutan_struktur ?? 999 }}" placeholder="Urutan struktur (1 paling atas)" class="rounded-lg border-slate-300">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_kepala_jurusan" value="1" @checked($item->is_kepala_jurusan) class="rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                    Tetapkan sebagai Kepala Jurusan
                </label>
            </div>
            <button class="mt-3 rounded-lg bg-[var(--color-primary)] px-3 py-2 text-white">Simpan Struktur</button>
        </form>
    </div>
</div>
@endforeach
<div>{{ $items->links() }}</div>
</div>
@endsection
