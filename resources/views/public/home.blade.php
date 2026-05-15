@extends('layouts.public')

@section('title', 'SMK Adiwiyata')

@section('content')
<section class="relative overflow-hidden rounded-[2rem]">
    <img src="{{ asset('assets/home/hero-school.jpg') }}" alt="Gedung sekolah" class="h-[420px] w-full object-cover lg:h-[560px]">
    <div class="absolute inset-0 bg-gradient-to-r from-[rgba(17,35,58,.88)] via-[rgba(17,35,58,.72)] to-[rgba(17,35,58,.28)]"></div>
    <div class="absolute inset-0 flex items-center px-6 lg:px-14">
        <div class="max-w-3xl text-white">
            <p class="text-xs uppercase tracking-[0.25em] text-[var(--color-accent)] lg:text-sm">Selamat Datang Siswa - Siswi Baru</p>
            <h1 class="mt-4 text-3xl font-extrabold leading-tight lg:text-6xl">SMK ADIWIYATA SIAP LEPAS LANDAS MENUJU SMK MODERN</h1>
            <p class="mt-4 text-sm text-slate-100 lg:text-base">Pendidikan vokasi unggul berbasis industri, karakter, dan kompetensi masa depan.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('daftar-siswa.create') }}" class="rounded-xl bg-[var(--color-accent)] px-6 py-3 text-sm font-bold text-[var(--color-primary)]">DAFTAR PPDB MASUK SEKOLAH</a>
                <a href="{{ route('program-keahlian.index') }}" class="rounded-xl border border-white/60 px-6 py-3 text-sm font-bold">LIHAT JURUSAN</a>
            </div>
        </div>
    </div>
</section>

<section class="mt-10 grid gap-5 lg:grid-cols-3">
    <article class="card-hover overflow-hidden rounded-2xl bg-white shadow-sm">
        <img src="{{ asset('assets/home/majors-students.jpg') }}" alt="Kegiatan siswa" class="h-48 w-full object-cover">
        <div class="p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Find Your Majors</p>
            <h3 class="mt-2 text-xl font-bold text-[var(--color-primary)]">Informatika & Rekayasa Perangkat Lunak</h3>
            <p class="mt-2 text-sm text-slate-600">Jalur keahlian digital, software engineering, dan inovasi aplikasi berbasis industri.</p>
        </div>
    </article>
    <article class="card-hover overflow-hidden rounded-2xl bg-white shadow-sm">
        <img src="{{ asset('assets/home/classroom-tech.jpg') }}" alt="Kelas vokasi" class="h-48 w-full object-cover">
        <div class="p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Find Your Majors</p>
            <h3 class="mt-2 text-xl font-bold text-[var(--color-primary)]">Teknik Otomotif & Mesin</h3>
            <p class="mt-2 text-sm text-slate-600">Pendidikan vokasi modern untuk kendaraan ringan, sepeda motor, dan pemesinan.</p>
        </div>
    </article>
    <article class="card-hover overflow-hidden rounded-2xl bg-white shadow-sm">
        <img src="{{ asset('assets/home/teacher-class.jpg') }}" alt="Guru dan siswa" class="h-48 w-full object-cover">
        <div class="p-5">
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Find Your Majors</p>
            <h3 class="mt-2 text-xl font-bold text-[var(--color-primary)]">Elektro, Kimia, dan Geospasial</h3>
            <p class="mt-2 text-sm text-slate-600">Belajar langsung pada lingkungan praktik untuk siap kerja dan siap lanjut studi.</p>
        </div>
    </article>
</section>

<section class="mt-12">
    <div class="mb-5 flex items-end justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">School News</p>
            <h2 class="text-3xl font-bold text-[var(--color-primary)]">Berita Sekolah</h2>
        </div>
        <a href="{{ route('berita.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Semua Artikel</a>
    </div>
    <div class="grid gap-5 lg:grid-cols-3">
        @forelse($berita as $item)
            <article class="card-hover rounded-2xl border border-slate-200 bg-white p-5">
                <h3 class="line-clamp-2 text-lg font-semibold text-slate-900">{{ $item->judul }}</h3>
                <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($item->ringkasan ?: $item->konten, 130) }}</p>
                <a href="{{ route('berita.index') }}" class="mt-4 inline-block text-sm font-semibold text-[var(--color-primary)]">Baca Selengkapnya</a>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada berita.</p>
        @endforelse
    </div>
</section>

<section class="mt-12 rounded-3xl bg-white p-6 shadow-sm lg:p-10">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Program Keahlian</p>
            <h2 class="text-3xl font-bold text-[var(--color-primary)]">Pilihan Jurusan SMK Adiwiyata</h2>
        </div>
        <a href="{{ route('program-keahlian.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat Detail</a>
    </div>
    <div class="major-grid">
        @foreach($jurusanPilihan as $jurusan)
            <article class="major-card card-hover">
                <div class="overflow-hidden rounded-xl">
                    <img src="{{ $jurusan->image_path }}" alt="{{ $jurusan->nama }}" class="h-44 w-full object-cover">
                </div>
                <div class="mt-4 flex items-start justify-between gap-4">
                    <h3 class="text-xl font-extrabold leading-tight text-slate-900">{{ $jurusan->nama }}</h3>
                    <span class="rounded-full bg-[rgba(30,58,95,.08)] px-3 py-1 text-xs font-bold text-[var(--color-primary)]">Jurusan</span>
                </div>
                <p class="mt-3 text-sm text-slate-600">Program pembelajaran berbasis praktik untuk menyiapkan lulusan siap kerja dan siap kompetisi.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($jurusan->subJurusans->take(3) as $sub)
                        <span class="major-pill">{{ $sub->nama }}</span>
                    @endforeach
                    @if($jurusan->subJurusans->count() > 3)
                        <span class="major-pill">+{{ $jurusan->subJurusans->count() - 3 }} lainnya</span>
                    @endif
                </div>
                <div class="mt-5">
                    <a href="{{ route('program-keahlian.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[var(--color-primary)]">
                        Lihat jurusan lengkap
                        <span aria-hidden="true">-&gt;</span>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="mt-12 grid gap-6 lg:grid-cols-2">
    <div class="overflow-hidden rounded-3xl bg-[var(--color-primary)] text-white">
        <img src="{{ asset('assets/home/students-discussion.jpg') }}" alt="Siswa berdiskusi" class="h-64 w-full object-cover opacity-80">
        <div class="p-7">
            <h2 class="text-2xl font-bold">Welcome To The International Standard School</h2>
            <p class="mt-3 text-sm text-slate-100">SMK Adiwiyata berkomitmen membangun pendidikan vokasi modern dengan pembelajaran berbasis proyek dan kemitraan industri.</p>
        </div>
    </div>
    <div class="rounded-3xl bg-white p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Pendidik</p>
        <h2 class="text-3xl font-bold text-[var(--color-primary)]">Tim Pendidik</h2>
        <div class="mt-5 space-y-4">
            @forelse($teachers->getCollection()->take(4) as $teacher)
                <div class="rounded-2xl border border-slate-200 p-4">
                    <h3 class="font-semibold text-slate-900">{{ $teacher->user?->name }}</h3>
                    <p class="text-sm text-slate-600">{{ $teacher->keahlian_jurusan }}</p>
                </div>
            @empty
                <p class="text-sm text-slate-500">Data guru belum tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

<section class="mt-12 rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Struktur Sekolah</p>
            <h2 class="text-3xl font-bold text-[var(--color-primary)]">Jabatan Inti</h2>
        </div>
        <a href="{{ route('pendidik.index') }}" class="text-sm font-semibold text-[var(--color-primary)]">Lihat Struktur Lengkap</a>
    </div>
    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @forelse($strukturInti as $person)
            <article class="card-hover rounded-2xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[var(--color-accent)]">{{ $person->jabatan_struktural }}</p>
                <h3 class="mt-2 text-base font-bold text-slate-900">{{ $person->user?->name }}</h3>
                <p class="mt-1 text-sm text-slate-600">{{ $person->jurusan?->nama ?? 'Unit Sekolah' }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Struktur inti belum diatur.</p>
        @endforelse
    </div>
</section>

<section class="mt-12 rounded-3xl bg-gradient-to-r from-slate-100 to-slate-200 p-7">
    <h2 class="text-2xl font-bold text-[var(--color-primary)]">Informasi PPDB</h2>
    <p class="mt-2 text-sm text-slate-700">Pendaftaran peserta didik baru dibuka secara online dengan proses verifikasi administrasi oleh tim sekolah.</p>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('daftar-siswa.create') }}" class="rounded-xl bg-[var(--color-primary)] px-5 py-3 text-sm font-semibold text-white">Daftar PPDB Masuk Sekolah</a>
        <a href="{{ route('login') }}" class="rounded-xl border border-[var(--color-primary)] px-5 py-3 text-sm font-semibold text-[var(--color-primary)]">Masuk Sistem</a>
    </div>
</section>
@endsection
