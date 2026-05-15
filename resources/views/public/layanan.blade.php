@extends('layouts.public')
@section('title', 'Layanan')
@section('content')
<section class="rounded-3xl bg-white p-6 shadow-sm lg:p-8">
    <h1 class="text-3xl font-bold text-[var(--color-primary)]">Layanan Sekolah</h1>
    <p class="mt-2 text-sm text-slate-600">Informasi layanan utama untuk mendukung aktivitas belajar, administrasi, dan pembinaan siswa.</p>

    <div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse($layanans as $layanan)
            <article class="card-hover rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <h2 class="font-semibold text-slate-900">{{ $layanan->nama }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $layanan->deskripsi }}</p>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                Data layanan belum tersedia.
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $layanans->links() }}</div>
</section>

<section class="mt-8 rounded-3xl bg-white p-6 shadow-sm lg:p-8">
    <div class="mb-5 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-[var(--color-primary)]">Ekstrakurikuler Pendukung</h2>
            <p class="mt-1 text-sm text-slate-600">Kegiatan non-akademik yang mendukung pembinaan karakter dan prestasi siswa.</p>
        </div>
        <a href="{{ route('ekstrakurikuler.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat Semua</a>
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($ekskuls as $ekskul)
            <article class="card-hover rounded-2xl border border-slate-200 bg-white p-5">
                <h3 class="font-semibold text-slate-900">{{ $ekskul->nama }}</h3>
                <p class="mt-1 text-xs text-slate-500">Pembina: {{ $ekskul->pembina ?? '-' }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($ekskul->deskripsi, 120) }}</p>
                <p class="mt-3 text-xs font-semibold text-[var(--color-primary)]">Prestasi tercatat: {{ $ekskul->achievements->count() }}</p>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                Data ekstrakurikuler belum tersedia.
            </div>
        @endforelse
    </div>
</section>
@endsection
