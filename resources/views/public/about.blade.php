@extends('layouts.public')
@section('title', 'Tentang Sekolah')
@section('content')
<section class="relative overflow-hidden rounded-[2rem]">
    <img
        src="https://cdn.pixabay.com/photo/2017/02/24/02/37/classroom-2093743_1280.jpg"
        alt="Ruang kelas sekolah"
        class="h-[360px] w-full object-cover lg:h-[460px]"
        loading="lazy"
    >
    <div class="absolute inset-0 bg-gradient-to-r from-[rgba(17,35,58,.88)] via-[rgba(17,35,58,.7)] to-[rgba(17,35,58,.4)]"></div>
    <div class="absolute inset-0 px-6 py-14 text-white lg:px-12">
        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[var(--color-accent)]">Tentang Kami</p>
        <h1 class="mt-3 max-w-3xl text-3xl font-extrabold leading-tight lg:text-5xl">SMP Negeri 3 Sungai Mandau Membangun Generasi Berprestasi dan Berkarakter</h1>
        <p class="mt-4 max-w-3xl text-sm text-slate-100 lg:text-base">
            Halaman ini berisi profil sementara untuk kebutuhan pengembangan awal website. Konten dapat diperbarui sesuai data resmi sekolah kapan saja.
        </p>
    </div>
</section>

<section class="mt-10 grid gap-6 lg:grid-cols-3">
    <article class="card-hover rounded-2xl border border-slate-200 bg-white p-6">
        <img
            src="https://cdn.pixabay.com/photo/2018/09/11/19/49/education-3670453_1280.jpg"
            alt="Siswa di lingkungan sekolah"
            class="mb-4 h-40 w-full rounded-xl object-cover"
            loading="lazy"
        >
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Asal Usul Sekolah</h2>
        <p class="mt-3 text-sm leading-7 text-slate-600">
            SMP Negeri 3 Sungai Mandau merupakan sekolah menengah pertama di Kecamatan Sungai Mandau, Kabupaten Siak, Provinsi Riau yang berkomitmen memberikan layanan pendidikan berkualitas.
            Pada tahap awal, sekolah fokus pada bidang teknik dasar dan pembinaan karakter kerja.
        </p>
    </article>
    <article class="card-hover rounded-2xl border border-slate-200 bg-white p-6">
        <img
            src="https://cdn.pixabay.com/photo/2017/06/07/18/23/computer-2381149_1280.jpg"
            alt="Laboratorium komputer sekolah"
            class="mb-4 h-40 w-full rounded-xl object-cover"
            loading="lazy"
        >
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Perkembangan</h2>
        <p class="mt-3 text-sm leading-7 text-slate-600">
            Dalam perjalanannya, program keahlian bertambah mengikuti kebutuhan industri nasional. Kurikulum diperkuat dengan pembelajaran berbasis proyek,
            praktik bengkel, sertifikasi kompetensi, dan kolaborasi magang bersama mitra usaha.
        </p>
    </article>
    <article class="card-hover rounded-2xl border border-slate-200 bg-white p-6">
        <img
            src="https://cdn.pixabay.com/photo/2024/01/10/16/18/working-8499918_640.jpg"
            alt="Praktik kompetensi vokasi"
            class="mb-4 h-40 w-full rounded-xl object-cover"
            loading="lazy"
        >
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Arah Masa Depan</h2>
        <p class="mt-3 text-sm leading-7 text-slate-600">
            SMP Negeri 3 Sungai Mandau menargetkan diri sebagai sekolah yang mengintegrasikan literasi digital, budaya mutu, dan pembentukan karakter Profil Pelajar Pancasila
            agar lulusan mampu bersaing di dunia kerja maupun perguruan tinggi.
        </p>
    </article>
</section>

<section class="mt-10 grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-7">
        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Visi</p>
        <p class="mt-3 text-lg font-semibold leading-relaxed text-slate-800">
            Menjadi sekolah kejuruan unggul yang menghasilkan lulusan kompeten, berintegritas, dan adaptif terhadap perkembangan industri.
        </p>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-7">
        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Misi</p>
        <ul class="mt-3 space-y-2 text-sm leading-7 text-slate-600">
            <li>1. Menyelenggarakan pembelajaran berbasis kompetensi dan kebutuhan industri.</li>
            <li>2. Menguatkan pendidikan karakter, disiplin, dan etika profesional.</li>
            <li>3. Memperluas kemitraan dunia usaha dan dunia kerja untuk praktik lapangan.</li>
            <li>4. Mengembangkan budaya inovasi, teknologi, dan kewirausahaan siswa.</li>
        </ul>
    </div>
</section>

<section class="mt-10 rounded-2xl border border-slate-200 bg-white p-7">
    <p class="text-xs font-semibold uppercase tracking-[0.15em] text-slate-500">Tonggak Sekolah</p>
    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="rounded-xl bg-slate-50 p-4">
            <p class="text-sm font-bold text-[var(--color-primary)]">2004 - Perintisan</p>
            <p class="mt-2 text-sm text-slate-600">Pembukaan program teknik dasar dan penerimaan angkatan pertama.</p>
        </div>
        <div class="rounded-xl bg-slate-50 p-4">
            <p class="text-sm font-bold text-[var(--color-primary)]">2012 - Ekspansi Program</p>
            <p class="mt-2 text-sm text-slate-600">Penambahan jurusan strategis dan penguatan laboratorium praktik.</p>
        </div>
        <div class="rounded-xl bg-slate-50 p-4">
            <p class="text-sm font-bold text-[var(--color-primary)]">2020 - Transformasi Digital</p>
            <p class="mt-2 text-sm text-slate-600">Implementasi sistem pembelajaran digital dan kemitraan industri berbasis teknologi.</p>
        </div>
    </div>
</section>

<section class="mt-10 grid gap-6 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-7">
        <img
            src="https://cdn.pixabay.com/photo/2016/09/28/04/35/classroom-1699745_640.jpg"
            alt="Ruang belajar siswa"
            class="mb-4 h-44 w-full rounded-xl object-cover"
            loading="lazy"
        >
        <h2 class="text-xl font-bold text-[var(--color-primary)]">Fasilitas Utama</h2>
        <ul class="mt-4 space-y-2 text-sm leading-7 text-slate-600">
            <li>- Bengkel praktik teknik dan otomotif.</li>
            <li>- Laboratorium komputer dan jaringan.</li>
            <li>- Laboratorium analisis kimia.</li>
            <li>- Ruang kelas multimedia dan perpustakaan digital.</li>
            <li>- Area pembinaan ekstrakurikuler dan kegiatan siswa.</li>
        </ul>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-7">
        <img
            src="https://cdn.pixabay.com/photo/2015/08/05/13/55/children-876543_640.jpg"
            alt="Kegiatan kolaborasi siswa"
            class="mb-4 h-44 w-full rounded-xl object-cover"
            loading="lazy"
        >
        <h2 class="text-xl font-bold text-[var(--color-primary)]">Kemitraan Industri</h2>
        <p class="mt-4 text-sm leading-7 text-slate-600">
            Sekolah menjalin kerja sama dengan berbagai perusahaan lokal dan nasional untuk program magang, guru tamu, penyelarasan kurikulum, dan rekrutmen lulusan.
            Melalui kemitraan ini, siswa memperoleh pengalaman kerja nyata sebelum lulus.
        </p>
    </div>
</section>
@endsection
