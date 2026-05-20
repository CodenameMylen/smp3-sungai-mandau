@extends('layouts.public')
@section('title', $news->judul)
@section('content')
<div class="max-w-6xl mx-auto space-y-6">
    <!-- Breadcrumb -->
    <nav class="flex text-sm text-slate-500 gap-2 items-center">
        <a href="{{ route('home') }}" class="hover:text-[var(--color-primary)]">Beranda</a>
        <span>/</span>
        <a href="{{ route('berita.index') }}" class="hover:text-[var(--color-primary)]">Berita</a>
        <span>/</span>
        <span class="text-slate-800 line-clamp-1 font-medium">{{ $news->judul }}</span>
    </nav>

    <!-- Main Grid -->
    <div class="grid gap-8 lg:grid-cols-3">
        <!-- Content Area -->
        <article class="lg:col-span-2 space-y-6 bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
            <!-- News Header -->
            <div class="space-y-4">
                <span class="inline-flex rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-600">
                    Berita Sekolah
                </span>
                <h1 class="text-2xl md:text-4xl font-extrabold leading-tight text-slate-900">
                    {{ $news->judul }}
                </h1>
                
                <div class="flex items-center gap-4 text-xs text-slate-500 border-b border-slate-100 pb-4">
                    <span class="flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ optional($news->published_at)->format('d F Y') ?? $news->created_at->format('d F Y') }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Administrator
                    </span>
                </div>
            </div>

            <!-- News Image -->
            <div class="overflow-hidden rounded-2xl bg-slate-50 aspect-video relative max-h-[420px]">
                @if($news->gambar)
                    <img src="{{ asset('storage/' . $news->gambar) }}" alt="{{ $news->judul }}" class="w-full h-full object-cover">
                @else
                    <img src="https://cdn.pixabay.com/photo/2018/09/11/19/49/education-3670453_1280.jpg" alt="{{ $news->judul }}" class="w-full h-full object-cover">
                @endif
            </div>

            <!-- News Content -->
            <div class="prose max-w-none text-slate-700 leading-relaxed text-sm md:text-base space-y-4">
                {!! nl2br(e($news->konten)) !!}
            </div>

            <!-- Back to news list -->
            <div class="border-t border-slate-100 pt-6">
                <a href="{{ route('berita.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[var(--color-primary)] hover:underline">
                    &lt;- Kembali ke Daftar Berita
                </a>
            </div>
        </article>

        <!-- Sidebar Area -->
        <aside class="space-y-6">
            <!-- Other News Box -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 space-y-5">
                <h3 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">
                    Berita Terbaru Lainnya
                </h3>
                
                <div class="space-y-4">
                    @forelse($otherNews as $item)
                        <a href="{{ route('berita.show', $item->slug) }}" class="group block space-y-1">
                            <h4 class="text-sm font-bold text-slate-800 group-hover:text-[var(--color-primary)] transition line-clamp-2">
                                {{ $item->judul }}
                            </h4>
                            <p class="text-xs text-slate-400">
                                {{ optional($item->published_at)->format('d M Y') ?? $item->created_at->format('d M Y') }}
                            </p>
                        </a>
                    @empty
                        <p class="text-xs text-slate-500">Tidak ada berita terbaru lainnya.</p>
                    @endforelse
                </div>
            </div>

            <!-- Contact Box -->
            <div class="bg-gradient-to-br from-[var(--color-primary)] to-slate-800 text-white rounded-3xl p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-bold">Butuh Informasi?</h3>
                <p class="text-xs text-slate-200 leading-relaxed">Hubungi admin sekolah untuk mendapatkan detail PPDB atau pertanyaan seputar SMK Adiwiyata.</p>
                <div class="pt-2">
                    <a href="{{ route('layanan.index') }}" class="inline-block w-full text-center bg-[var(--color-accent)] text-[var(--color-primary)] rounded-xl py-2.5 text-xs font-bold shadow hover:bg-yellow-400 transition">
                        Hubungi Layanan Sekolah
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
