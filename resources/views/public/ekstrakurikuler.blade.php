@extends('layouts.public')
@section('title', 'Ekstrakurikuler')
@section('content')
<section class="rounded-3xl bg-white p-6 shadow-sm lg:p-8">
    <h1 class="text-3xl font-bold text-[var(--color-primary)]">Ekstrakurikuler</h1>
    <p class="mt-2 text-sm text-slate-600">Daftar kegiatan ekstrakurikuler siswa beserta pencapaian yang telah diraih.</p>

    <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
        @forelse($ekskuls as $ekskul)
            <article class="card-hover rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <h2 class="text-lg font-semibold text-slate-900">{{ $ekskul->nama }}</h2>
                <p class="mt-1 text-xs text-slate-500">Pembina: {{ $ekskul->pembina ?? '-' }}</p>
                <p class="mt-3 text-sm text-slate-600">{{ $ekskul->deskripsi }}</p>

                <div class="mt-4 space-y-2">
                    @forelse($ekskul->achievements->take(3) as $ach)
                        <div class="rounded-lg bg-white p-3 text-xs">
                            <p class="font-semibold text-slate-800">{{ $ach->judul }}</p>
                            <p class="text-slate-500">{{ strtoupper($ach->tingkat) }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-500">Belum ada pencapaian tercatat.</p>
                    @endforelse
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                Data ekstrakurikuler belum tersedia.
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $ekskuls->links() }}</div>
</section>
@endsection
