@extends('layouts.public')
@section('title', 'Berita Sekolah')
@section('content')
<div class="space-y-6">
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <span class="inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">Kabar Sekolah</span>
        <h1 class="mt-2 text-3xl font-bold text-[var(--color-primary)]">Berita & Pengumuman</h1>
        <p class="mt-2 text-sm text-slate-600">Dapatkan informasi, kabar terbaru, serta pengumuman resmi mengenai aktivitas, prestasi, dan agenda akademik SMK Adiwiyata.</p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse($berita as $item)
            <article class="card-hover flex flex-col justify-between rounded-2xl bg-white p-5 shadow-sm border border-slate-100">
                <div class="space-y-3">
                    <span class="text-xs text-slate-400 block">
                        {{ optional($item->published_at)->format('d F Y') ?? $item->created_at->format('d F Y') }}
                    </span>
                    <h2 class="font-bold text-slate-800 text-lg transition line-clamp-2">{{ $item->judul }}</h2>
                    <p class="text-sm text-slate-600 leading-relaxed line-clamp-3">{{ $item->ringkasan ?: \Illuminate\Support\Str::limit($item->konten, 120) }}</p>
                </div>
                <div class="pt-4 mt-4 border-t border-slate-50">
                    <a href="{{ route('berita.show', $item->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--color-primary)] hover:underline uppercase tracking-wider">
                        Baca Selengkapnya
                        <span>-&gt;</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500 bg-white">
                Belum ada berita atau pengumuman yang diterbitkan saat ini.
            </div>
        @endforelse
    </div>

    <div class="mt-6 flex justify-center">{{ $berita->links() }}</div>
</div>
@endsection
