@extends('layouts.public')
@section('title', 'Galeri Sekolah — SMP Negeri 3 Sungai Mandau')
@section('content')
<section class="rounded-md border border-[#DDD8CE] bg-[#143D2B] p-7 text-[#FAF8F4] lg:p-10">
    <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.2em] text-[#F2EFE9]">Dokumentasi Kegiatan &amp; Lingkungan Sekolah</p>
    <h1 class="font-editorial mt-2 text-3xl lg:text-5xl">Galeri SMP Negeri 3 Sungai Mandau</h1>
    <p class="mt-3 max-w-2xl text-sm leading-relaxed text-[#F2EFE9]">
        Kumpulan dokumentasi kegiatan pembelajaran, ekstrakurikuler, kebersamaan warga sekolah, serta suasana lingkungan SMP Negeri 3 Sungai Mandau ({{ count($images) }} foto).
    </p>
</section>

<section x-data="{ activeImage: null }" class="mt-8">
    @if(count($images) > 0)
        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach($images as $index => $img)
                <button
                    type="button"
                    @click="activeImage = '{{ asset($img) }}'"
                    class="group overflow-hidden rounded-md border border-[#DDD8CE] bg-white text-left transition hover:border-[#143D2B] hover:shadow-md"
                >
                    <div class="aspect-[4/3] overflow-hidden bg-[#F2EFE9]">
                        <img
                            src="{{ asset($img) }}"
                            alt="Dokumentasi SMP Negeri 3 Sungai Mandau #{{ $index + 1 }}"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                        >
                    </div>
                    <div class="flex items-center justify-between px-3 py-2.5">
                        <span class="font-mono-meta text-[11px] font-bold text-[#143D2B]">Dokumentasi #{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[11px] text-[#78716C] group-hover:text-[#B45309]">Perbesar -&gt;</span>
                    </div>
                </button>
            @endforeach
        </div>
    @else
        <div class="rounded-md border border-[#DDD8CE] bg-white p-8 text-center text-sm text-[#78716C]">
            Belum ada foto pada galeri sekolah.
        </div>
    @endif

    <div
        x-cloak
        x-show="activeImage"
        @click.self="activeImage = null"
        @keydown.escape.window="activeImage = null"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
    >
        <div class="relative max-h-[90vh] max-w-4xl overflow-hidden rounded-md bg-white p-2 shadow-2xl">
            <button
                type="button"
                @click="activeImage = null"
                class="absolute right-4 top-4 rounded bg-[#143D2B] px-3 py-1.5 text-xs font-bold text-white hover:bg-[#0D291D]"
            >
                Tutup
            </button>
            <img :src="activeImage" alt="Pratinjau Foto Galeri" class="max-h-[82vh] w-auto rounded object-contain">
        </div>
    </div>
</section>
@endsection
