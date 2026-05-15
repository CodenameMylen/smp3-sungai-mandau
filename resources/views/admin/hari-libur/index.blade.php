@extends('layouts.dashboard')
@section('title', 'Hari Libur')
@section('heading', 'Manajemen Hari Libur')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 xl:grid-cols-2">
    <form method="POST" action="{{ route('admin.hari-libur.store') }}" class="surface-card space-y-3 p-5">
        @csrf
        <h3 class="text-lg font-bold text-[var(--color-primary)]">Tambah Hari Libur</h3>

        <label class="block text-sm">
            <span class="mb-1 block font-semibold text-slate-700">Nama Hari Libur</span>
            <input
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Contoh: Tahun Baru Masehi"
                class="w-full rounded-lg border-slate-300 text-sm"
                required
            >
        </label>

        <div class="grid gap-3 sm:grid-cols-2">
            <label class="block text-sm">
                <span class="mb-1 block font-semibold text-slate-700">Tanggal Mulai</span>
                <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}" class="w-full rounded-lg border-slate-300 text-sm" required>
            </label>
            <label class="block text-sm">
                <span class="mb-1 block font-semibold text-slate-700">Tanggal Selesai</span>
                <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" class="w-full rounded-lg border-slate-300 text-sm">
            </label>
        </div>

        <label class="block text-sm">
            <span class="mb-1 block font-semibold text-slate-700">Kategori</span>
            <select name="kategori" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="nasional" @selected(old('kategori') === 'nasional')>Libur Nasional</option>
                <option value="sekolah" @selected(old('kategori') === 'sekolah')>Libur Sekolah</option>
            </select>
        </label>

        <label class="block text-sm">
            <span class="mb-1 block font-semibold text-slate-700">Keterangan</span>
            <textarea name="keterangan" rows="3" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Opsional">{{ old('keterangan') }}</textarea>
        </label>

        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', '1') === '1')>
            Aktifkan hari libur
        </label>

        <button type="submit" class="btn-brand rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">
            Simpan Hari Libur
        </button>
    </form>

    <div class="surface-card p-5">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-bold text-[var(--color-primary)]">Daftar Hari Libur</h3>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $items->total() }} data</span>
        </div>

        <div class="mt-4 space-y-3">
            @forelse($items as $item)
                <div class="rounded-xl border border-slate-200 p-3">
                    <form method="POST" action="{{ route('admin.hari-libur.update', $item) }}" class="space-y-2">
                        @csrf
                        @method('PATCH')
                        <div class="grid gap-2 md:grid-cols-2">
                            <input
                                type="text"
                                name="nama"
                                value="{{ $item->nama }}"
                                class="rounded-lg border-slate-300 text-sm"
                                required
                            >
                            <select name="kategori" class="rounded-lg border-slate-300 text-sm">
                                <option value="nasional" @selected($item->kategori === 'nasional')>Libur Nasional</option>
                                <option value="sekolah" @selected($item->kategori === 'sekolah')>Libur Sekolah</option>
                            </select>
                        </div>

                        <div class="grid gap-2 md:grid-cols-2">
                            <input type="date" name="tanggal_mulai" value="{{ optional($item->tanggal_mulai)->toDateString() }}" class="rounded-lg border-slate-300 text-sm" required>
                            <input type="date" name="tanggal_selesai" value="{{ optional($item->tanggal_selesai)->toDateString() }}" class="rounded-lg border-slate-300 text-sm">
                        </div>

                        <textarea name="keterangan" rows="2" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Keterangan (opsional)">{{ $item->keterangan }}</textarea>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked($item->is_active)>
                                Aktif
                            </label>
                            <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white">Update</button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('admin.hari-libur.destroy', $item) }}" onsubmit="return confirm('Hapus hari libur ini?')" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Hapus</button>
                    </form>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-center text-sm text-slate-500">
                    Belum ada data hari libur.
                </p>
            @endforelse
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </div>
</div>
@endsection
