@extends('layouts.public')
@section('title', 'Tentang Sekolah — SMP Negeri 3 Sungai Mandau')
@section('content')
<section class="relative overflow-hidden rounded-md border border-[#DDD8CE] bg-[#143D2B] text-[#FAF8F4]">
    <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full bg-[#B45309]/20 blur-3xl mg-hero-orb" aria-hidden="true"></div>
    <div class="relative grid items-center lg:grid-cols-12">
        <div class="p-7 lg:col-span-7 lg:p-10">
            <p class="mg-title-in mg-title-in-d1 font-mono-meta text-[11px] font-bold uppercase tracking-[0.2em] text-[#F2EFE9]">Profil Resmi Sekolah • Kemendikdasmen</p>
            <h1 class="mg-title-in mg-title-in-d2 font-editorial mt-2 text-3xl lg:text-5xl">SMP Negeri 3 Sungai Mandau</h1>
            <p class="mg-title-in mg-title-in-d3 mt-3 text-sm leading-relaxed text-[#F2EFE9]">
                Sekolah Menengah Pertama Negeri berakreditasi B di Sungai Selodang, Kecamatan Sungai Mandau, Kabupaten Siak, Provinsi Riau yang menyelenggarakan pendidikan Kurikulum SMP Merdeka.
            </p>
        </div>
        <div class="overflow-hidden lg:col-span-5">
            <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="mg-hero-kenburns h-56 w-full object-cover object-center lg:h-64">
        </div>
    </div>
</section>

<section data-mg-reveal class="mt-8 overflow-hidden rounded-md border border-[#DDD8CE] bg-white">
    <div class="border-b border-[#DDD8CE] bg-[#F2EFE9] px-6 py-4">
        <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Identitas Resmi Sekolah</p>
        <h2 class="font-editorial mt-1 text-2xl text-[#1C1917]">Data Pokok Pendidikan (Dapodik)</h2>
    </div>
    <div class="divide-y divide-[#DDD8CE] text-sm">
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">Nama Satuan Pendidikan</span>
            <span class="font-bold text-[#1C1917] md:col-span-8">SMP Negeri 3 Sungai Mandau</span>
        </div>
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">NPSN</span>
            <span class="font-mono-meta font-bold text-[#143D2B] md:col-span-8">10405052</span>
        </div>
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">Status / Bentuk Pendidikan</span>
            <span class="text-[#1C1917] md:col-span-8">Negeri / Sekolah Menengah Pertama (SMP)</span>
        </div>
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">Akreditasi</span>
            <span class="font-mono-meta font-bold text-[#B45309] md:col-span-8">B</span>
        </div>
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">Kurikulum</span>
            <span class="text-[#1C1917] md:col-span-8">Kurikulum SMP Merdeka</span>
        </div>
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">Penyelenggaraan</span>
            <span class="text-[#1C1917] md:col-span-8">Sehari Penuh / 5 Hari</span>
        </div>
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">Alamat</span>
            <span class="text-[#1C1917] md:col-span-8">Sungai Selodang, Kecamatan Sungai Mandau, Kabupaten Siak, Provinsi Riau, Kode Pos 28885</span>
        </div>
        <div class="grid gap-2 px-6 py-3.5 md:grid-cols-12">
            <span class="font-mono-meta text-xs font-bold text-[#78716C] md:col-span-4">Email Resmi</span>
            <span class="font-mono-meta text-[#143D2B] md:col-span-8">smpnegeri3sungaimandau@gmail.com</span>
        </div>
    </div>
</section>

<section data-mg-stagger="90" class="mt-8 grid gap-6 lg:grid-cols-2">
    <div data-mg-reveal="left" class="mg-card rounded-md border border-[#DDD8CE] bg-white p-6">
        <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Visi Sekolah</p>
        <p class="mt-3 text-sm leading-relaxed text-[#57534E]">
            Mewujudkan peserta didik SMP Negeri 3 Sungai Mandau yang berakhlak mulia, berprestasi dalam bidang akademik maupun non-akademik, serta berkarakter Profil Pelajar Pancasila.
        </p>
    </div>
    <div data-mg-reveal="right" class="mg-card rounded-md border border-[#DDD8CE] bg-white p-6">
        <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Misi Sekolah</p>
        <ul class="mt-3 space-y-2 text-sm text-[#57534E]">
            <li>1. Menyelenggarakan pembelajaran Kurikulum SMP Merdeka secara aktif, inovatif, dan bermakna.</li>
            <li>2. Membina karakter disiplin, kepedulian lingkungan, dan literasi peserta didik Kelas VII–IX.</li>
            <li>3. Mengembangkan potensi bakat dan minat melalui kegiatan kokurikuler dan ekstrakurikuler sekolah.</li>
        </ul>
    </div>
</section>

<section data-mg-reveal class="mt-8 overflow-hidden rounded-md border border-[#DDD8CE] bg-white">
    <div class="border-b border-[#DDD8CE] bg-[#F2EFE9] px-6 py-4">
        <p class="font-mono-meta text-[11px] font-bold uppercase tracking-[0.15em] text-[#B45309]">Identitas Visual</p>
        <h2 class="font-editorial mt-1 text-2xl text-[#1C1917]">Filosofi Logo SMP Negeri 3 Sungai Mandau, Kabupaten Siak</h2>
    </div>
    <div class="grid items-start gap-8 p-6 lg:grid-cols-12 lg:p-8">
        <div class="relative flex flex-col items-center justify-center rounded-md border border-[#DDD8CE] bg-[#FAF8F4] p-6 text-center lg:col-span-4">
            <div class="relative flex h-52 w-52 items-center justify-center">
                <svg class="mg-hero-ring pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 220 220" fill="none" aria-hidden="true">
                    <circle cx="110" cy="110" r="102" stroke="#B45309" stroke-opacity="0.32" stroke-width="1" stroke-dasharray="6 9"/>
                </svg>
                <img src="{{ asset('assets/logo-smpn3.svg') }}" alt="Logo SMP Negeri 3 Sungai Mandau" class="mg-float-slow relative z-10 h-40 w-40 object-contain drop-shadow-sm">
            </div>
            <p class="mt-4 text-sm font-bold text-[#143D2B]">SMP Negeri 3 Sungai Mandau</p>
            <p class="font-mono-meta mt-1 text-[11px] text-[#78716C]">Kabupaten Siak • Provinsi Riau</p>
        </div>
        <div data-mg-stagger="65" class="grid gap-4 sm:grid-cols-2 lg:col-span-8">
            <div data-mg-reveal="scale" class="mg-card rounded border border-[#DDD8CE] bg-[#FAF8F4] p-4">
                <h3 class="text-sm font-bold text-[#143D2B]">Bentuk Lingkaran</h3>
                <p class="mt-1 text-xs leading-relaxed text-[#57534E]">
                    Melambangkan kebulatan tekad, persatuan, serta lingkungan pendidikan yang inklusif dan berkelanjutan bagi seluruh warga sekolah.
                </p>
            </div>
            <div class="rounded border border-[#DDD8CE] bg-[#FAF8F4] p-4">
                <h3 class="text-sm font-bold text-[#143D2B]">Buku Terbuka</h3>
                <p class="mt-1 text-xs leading-relaxed text-[#57534E]">
                    Simbol sumber ilmu pengetahuan, jendela dunia, dan fondasi dasar pembelajaran yang menjadi landasan utama proses pendidikan di sekolah.
                </p>
            </div>
            <div class="rounded border border-[#DDD8CE] bg-[#FAF8F4] p-4">
                <h3 class="text-sm font-bold text-[#143D2B]">Bambu / Pucuk Rebung</h3>
                <p class="mt-1 text-xs leading-relaxed text-[#57534E]">
                    Menggambarkan pertumbuhan, ketahanan, serta fleksibilitas. Bambu tumbuh akar dulu sebelum menjulang tinggi, melambangkan karakter siswa yang kokoh, bertekad kuat, serta siap beradaptasi dengan perkembangan zaman tanpa kehilangan identitas.
                </p>
            </div>
            <div class="rounded border border-[#DDD8CE] bg-[#FAF8F4] p-4">
                <h3 class="text-sm font-bold text-[#143D2B]">Warna Hijau</h3>
                <p class="mt-1 text-xs leading-relaxed text-[#57534E]">
                    Melambangkan pertumbuhan, kesegaran, kedamaian, dan keharmonian dengan alam sekitar di wilayah Sungai Mandau.
                </p>
            </div>
            <div class="rounded border border-[#DDD8CE] bg-[#FAF8F4] p-4">
                <h3 class="text-sm font-bold text-[#B45309]">Warna Emas / Kuning pada Tulisan &amp; Bingkai</h3>
                <p class="mt-1 text-xs leading-relaxed text-[#57534E]">
                    Simbol kejayaan, kemuliaan, serta prestasi tinggi yang ingin dicapai oleh sekolah dan para siswanya.
                </p>
            </div>
            <div class="rounded border border-[#DDD8CE] bg-[#FAF8F4] p-4">
                <h3 class="text-sm font-bold text-[#B45309]">Bintang / Bunga Pembatas</h3>
                <p class="mt-1 text-xs leading-relaxed text-[#57534E]">
                    Melambangkan ketuhanan, nilai-nilai moral, serta cita-cita luhur yang menjadi pedoman dalam menuntut ilmu.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
