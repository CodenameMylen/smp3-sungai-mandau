@extends('layouts.public')

@section('title', 'SMP Negeri 3 Sungai Mandau')

@section('content')
<section class="relative overflow-hidden rounded-[2rem]">
    <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="h-[420px] w-full object-cover object-center lg:h-[560px]">
    <div class="absolute inset-0 bg-gradient-to-r from-[rgba(17,35,58,.90)] via-[rgba(17,35,58,.72)] to-[rgba(17,35,58,.25)]"></div>
    <div class="absolute inset-0 flex items-center px-6 lg:px-14">
        <div class="max-w-3xl text-white">
            <p class="text-xs uppercase tracking-[0.25em] text-[var(--color-accent)] lg:text-sm">Tahun Pelajaran 2025 / 2026 • Kec. Sungai Mandau, Kab. Siak</p>
            <h1 class="mt-4 text-3xl font-extrabold leading-tight lg:text-6xl">SMP NEGERI 3 SUNGAI MANDAU</h1>
            <p class="mt-4 text-sm text-slate-100 lg:text-base">Mewujudkan peserta didik berakhlak mulia, berprestasi, dan berkarakter Profil Pelajar Pancasila.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('pendaftar.daftar-siswa.create') }}" class="rounded-xl bg-[var(--color-accent)] px-6 py-3 text-sm font-bold text-[var(--color-primary)]">DAFTAR PPDB MASUK SEKOLAH</a>
                <a href="{{ route('pendidik.index') }}" class="rounded-xl border border-white/60 px-6 py-3 text-sm font-bold">LIHAT STRUKTUR SEKOLAH</a>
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
                <a href="{{ route('berita.show', $item->slug) }}" class="mt-4 inline-block text-sm font-semibold text-[var(--color-primary)] hover:underline">Baca Selengkapnya</a>
            </article>
        @empty
            <p class="text-sm text-slate-500">Belum ada berita.</p>
        @endforelse
    </div>
</section>

<section class="mt-12 rounded-3xl bg-white p-6 shadow-sm lg:p-10">
    <div class="mb-6 flex items-end justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Program Akademik</p>
            <h2 class="text-3xl font-bold text-[var(--color-primary)]">Program Pembelajaran SMP Negeri 3 Sungai Mandau</h2>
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
        <img src="{{ asset('assets/home/guru-smpn3.jpg') }}" alt="Dewan Guru SMP Negeri 3 Sungai Mandau" class="h-64 w-full object-cover">
        <div class="p-7">
            <h2 class="text-2xl font-bold">SMP Negeri 3 Sungai Mandau</h2>
            <p class="mt-3 text-sm text-slate-100">Berkomitmen menyelenggarakan pendidikan berkualitas bagi siswa Kelas VII, VIII, dan IX di Kecamatan Sungai Mandau, Kabupaten Siak.</p>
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
                <p class="mt-1 text-xs text-slate-600">{{ $person->nip ? 'NIP. '.$person->nip : 'Staf / Komite Sekolah' }}</p>
            </article>
        @empty
            <p class="text-sm text-slate-500">Struktur inti belum diatur.</p>
        @endforelse
    </div>
</section>

<section class="mt-12 overflow-hidden rounded-[2rem] bg-gradient-to-br from-[var(--color-primary)] to-[#162a44] p-8 text-white shadow-lg lg:p-12">
    <div class="grid gap-8 lg:grid-cols-12 items-center">
        <div class="lg:col-span-7">
            <span class="rounded-full bg-[var(--color-accent)]/20 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-[var(--color-accent)]">
                Penerimaan Peserta Didik Baru (PPDB)
            </span>
            <h2 class="mt-4 text-3xl font-extrabold tracking-tight lg:text-4xl">
                Siap Bergabung di SMP Negeri 3 Sungai Mandau?
            </h2>
            <p class="mt-3 text-sm text-slate-300 lg:text-base leading-relaxed">
                Pendaftaran peserta didik baru kini dapat dilakukan dengan mudah secara online. Ikuti alur pendaftaran di bawah ini untuk memulai langkah sukses Anda.
            </p>
            
            <!-- Flow / Steps -->
            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                <div class="flex gap-3.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--color-accent)] text-xs font-extrabold text-[var(--color-primary)]">1</span>
                    <div>
                        <h4 class="text-sm font-bold text-white">Isi Formulir</h4>
                        <p class="mt-1 text-xs text-slate-300">Klik tombol pendaftaran untuk melengkapi data diri & berkas secara online.</p>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--color-accent)] text-xs font-extrabold text-[var(--color-primary)]">2</span>
                    <div>
                        <h4 class="text-sm font-bold text-white">Verifikasi Data</h4>
                        <p class="mt-1 text-xs text-slate-300">Tim panitia PPDB kami akan menyeleksi berkas administrasi Anda.</p>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--color-accent)] text-xs font-extrabold text-[var(--color-primary)]">3</span>
                    <div>
                        <h4 class="text-sm font-bold text-white">Cek Kelulusan</h4>
                        <p class="mt-1 text-xs text-slate-300">Pantau pengumuman hasil kelulusan langsung di panel PPDB.</p>
                    </div>
                </div>
                <div class="flex gap-3.5">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[var(--color-accent)] text-xs font-extrabold text-[var(--color-primary)]">4</span>
                    <div>
                        <h4 class="text-sm font-bold text-white">Login & Belajar</h4>
                        <p class="mt-1 text-xs text-slate-300">Setelah diterima, masuk dengan Nomor Induk Anda untuk memulai studi.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="flex flex-col gap-4 lg:col-span-5 lg:pl-6">
            <div class="rounded-2xl bg-white/5 border border-white/10 p-6 backdrop-blur-sm">
                <h3 class="text-lg font-bold text-white mb-2">Daftar Sekarang</h3>
                <p class="text-xs text-slate-300 mb-6">Pendaftaran Gelombang I dibuka hingga kuota selesai.</p>
                <div class="flex flex-col gap-3">
                    <a href="{{ route('pendaftar.daftar-siswa.create') }}" class="flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-6 py-3.5 text-center text-sm font-bold text-[var(--color-primary)] shadow-md hover:scale-[1.02] active:scale-[0.98] transition duration-200">
                        MULAI DAFTAR PPDB SISWA BARU
                    </a>
                    <a href="{{ route('login') }}" class="flex items-center justify-center rounded-xl border border-white/30 hover:border-white/60 hover:bg-white/5 px-6 py-3.5 text-center text-sm font-semibold text-white transition duration-200">
                        Masuk ke Sistem (Jika Sudah Punya Akun)
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
