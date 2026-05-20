@extends('layouts.dashboard')
@section('title', 'PPDB')
@section('heading', 'Manajemen PPDB')
@section('sidebar') @include('admin.partials.sidebar') @endsection
@section('content')

<div
    x-data="{
        /* ===== Modal Konfirmasi Aksi ===== */
        open: false,
        type: '',
        url: '',
        name: '',
        requireNote: false,
        note: '',
        openModal(type, url, name, requireNote = false) {
            this.type = type; this.url = url; this.name = name;
            this.requireNote = requireNote; this.note = ''; this.open = true;
        },
        get title() {
            return { approve: 'Setujui Pendaftaran', reject: 'Tolak Pendaftaran', revision: 'Minta Kirim Ulang' }[this.type] || '';
        },
        get btnClass() {
            return { approve: 'bg-emerald-600 hover:bg-emerald-700', reject: 'bg-red-600 hover:bg-red-700', revision: 'bg-amber-500 hover:bg-amber-600' }[this.type] || '';
        },
        get btnLabel() {
            return { approve: 'Ya, Setujui', reject: 'Ya, Tolak', revision: 'Kirim Permintaan' }[this.type] || 'Konfirmasi';
        },

        /* ===== Modal Detail Pendaftar ===== */
        detailOpen: false,
        detail: {},
        openDetail(data) {
            this.detail = data;
            this.detailOpen = true;
        }
    }"
    class="space-y-6"
>

    {{-- ===== MODAL KONFIRMASI AKSI ===== --}}
    <div x-cloak x-show="open" class="fixed inset-0 z-50 flex items-center justify-center p-4"
        x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="open = false"></div>
        <div class="relative z-10 w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl">
            <form method="POST" :action="url">
                @csrf
                <div class="space-y-4">
                    <div class="flex items-start gap-4">
                        <div :class="{
                            'bg-emerald-100 text-emerald-600': type === 'approve',
                            'bg-red-100 text-red-600': type === 'reject',
                            'bg-amber-100 text-amber-600': type === 'revision'
                        }" class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full">
                            <template x-if="type === 'approve'"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></template>
                            <template x-if="type === 'reject'"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></template>
                            <template x-if="type === 'revision'"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg></template>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900" x-text="title"></h3>
                            <p class="mt-1 text-sm text-slate-500">Pendaftar: <strong x-text="name" class="text-slate-700"></strong></p>
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-slate-700">
                            Catatan / Keterangan
                            <span x-show="requireNote" class="text-red-500 ml-0.5">*</span>
                            <span x-show="!requireNote" class="font-normal text-slate-400">(opsional)</span>
                        </label>
                        <textarea name="catatan" x-model="note" :required="requireNote" rows="3" placeholder="Tulis catatan untuk pendaftar..." class="mt-1 w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]"></textarea>
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="open = false" class="flex-1 rounded-xl border border-slate-300 bg-white py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</button>
                        <button type="submit" :class="btnClass" class="flex-1 rounded-xl py-2.5 text-sm font-bold text-white transition" x-text="btnLabel"></button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== MODAL DETAIL PENDAFTAR SISWA ===== --}}
    <div x-cloak x-show="detailOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 overflow-y-auto"
        x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="detailOpen = false"></div>
        <div class="relative z-10 my-8 w-full max-w-2xl rounded-2xl bg-white shadow-2xl overflow-hidden">
            {{-- Header Modal --}}
            <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Detail Pendaftar</h3>
                    <p class="text-xs text-slate-500" x-text="detail.tipe === 'siswa' ? 'Data Pendaftaran Siswa Baru (PPDB)' : 'Data Pendaftaran Guru Baru'"></p>
                </div>
                <button @click="detailOpen = false" class="rounded-xl p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="max-h-[75vh] overflow-y-auto p-6 space-y-5">
                {{-- Badge Status --}}
                <div class="flex items-center gap-3">
                    <span class="text-sm font-semibold text-slate-500">Status:</span>
                    <span :class="{
                        'bg-emerald-100 text-emerald-700': detail.status === 'approved',
                        'bg-red-100 text-red-700': detail.status === 'rejected',
                        'bg-amber-100 text-amber-700': detail.status === 'revision_requested',
                        'bg-slate-100 text-slate-600': detail.status === 'pending'
                    }" class="inline-flex rounded-full px-3 py-1 text-xs font-bold" x-text="detail.status_label"></span>
                    <span class="text-xs text-slate-400" x-text="detail.reviewed_at ? 'Diproses: ' + detail.reviewed_at : ''"></span>
                </div>

                {{-- Data Pribadi --}}
                <div class="rounded-xl bg-slate-50 p-4 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-[var(--color-primary)]">Data Pribadi</p>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-2 text-sm">
                        <div><span class="text-slate-400 text-xs">Nama Lengkap</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.nama_lengkap"></p></div>
                        <div><span class="text-slate-400 text-xs">Alamat Email</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.email"></p></div>
                        <template x-if="detail.tipe === 'siswa'">
                            <div><span class="text-slate-400 text-xs">Tempat, Tgl Lahir</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.tempat_lahir + ', ' + detail.tanggal_lahir"></p></div>
                        </template>
                        <div><span class="text-slate-400 text-xs">No. HP</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.no_hp"></p></div>
                        <template x-if="detail.tipe === 'siswa'">
                            <div><span class="text-slate-400 text-xs">No. HP Orang Tua</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.no_hp_ortu"></p></div>
                        </template>
                        <template x-if="detail.tipe === 'guru' && detail.nip">
                            <div><span class="text-slate-400 text-xs">NIP</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.nip"></p></div>
                        </template>
                        <div class="col-span-2"><span class="text-slate-400 text-xs">Alamat</span><p class="font-semibold text-slate-800 mt-0.5 leading-relaxed" x-text="detail.alamat"></p></div>
                    </div>
                </div>

                {{-- Jurusan & Nilai (Siswa Only) --}}
                <template x-if="detail.tipe === 'siswa'">
                    <div class="space-y-3">
                        <div class="rounded-xl bg-indigo-50 p-4 space-y-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-indigo-700">Pilihan Jurusan</p>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div><span class="text-slate-400 text-xs">Jurusan</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.jurusan"></p></div>
                                <div><span class="text-slate-400 text-xs">Sub-Jurusan</span><p class="font-semibold text-slate-800 mt-0.5" x-text="detail.sub_jurusan"></p></div>
                            </div>
                        </div>
                        <div class="rounded-xl bg-emerald-50 p-4 space-y-3">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Nilai Rapor (Skala 0-100)</p>
                            <div class="grid grid-cols-2 gap-3 text-sm">
                                <div class="rounded-lg bg-white p-3 text-center shadow-sm">
                                    <p class="text-xs text-slate-400">Bahasa Indonesia</p>
                                    <p class="text-xl font-extrabold text-[var(--color-primary)] mt-1" x-text="detail.nilai_indonesia"></p>
                                </div>
                                <div class="rounded-lg bg-white p-3 text-center shadow-sm">
                                    <p class="text-xs text-slate-400">Matematika</p>
                                    <p class="text-xl font-extrabold text-[var(--color-primary)] mt-1" x-text="detail.nilai_matematika"></p>
                                </div>
                                <div class="rounded-lg bg-white p-3 text-center shadow-sm">
                                    <p class="text-xs text-slate-400">IPA</p>
                                    <p class="text-xl font-extrabold text-[var(--color-primary)] mt-1" x-text="detail.nilai_ipa"></p>
                                </div>
                                <div class="rounded-lg bg-white p-3 text-center shadow-sm">
                                    <p class="text-xs text-slate-400">Bahasa Inggris</p>
                                    <p class="text-xl font-extrabold text-[var(--color-primary)] mt-1" x-text="detail.nilai_inggris"></p>
                                </div>
                            </div>
                            <div class="rounded-lg bg-[var(--color-primary)] p-3 text-center">
                                <p class="text-xs text-slate-200">Rata-Rata Keseluruhan</p>
                                <p class="text-2xl font-extrabold text-white mt-1" x-text="detail.nilai_rata_rata"></p>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Berkas Lampiran --}}
                <div class="rounded-xl bg-slate-50 p-4 space-y-3">
                    <p class="text-xs font-bold uppercase tracking-wider text-[var(--color-primary)]">Berkas Lampiran</p>
                    <div class="grid gap-2">
                        <template x-for="file in detail.files" :key="file.label">
                            <a :href="file.url" target="_blank"
                                class="flex items-center justify-between rounded-xl border border-slate-200 bg-white px-4 py-3 hover:border-[var(--color-primary)] hover:bg-indigo-50 transition group">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 group-hover:bg-indigo-200 transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <span class="text-sm font-semibold text-slate-700" x-text="file.label"></span>
                                </div>
                                <span class="text-xs font-bold text-indigo-600 group-hover:text-indigo-800 transition flex items-center gap-1">
                                    Buka File
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </span>
                            </a>
                        </template>
                    </div>
                </div>

                {{-- Catatan Admin --}}
                <template x-if="detail.catatan">
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Catatan dari Admin</p>
                        <p class="mt-2 text-sm text-amber-900 leading-relaxed" x-text="detail.catatan"></p>
                    </div>
                </template>

                {{-- Tanggal Daftar --}}
                <p class="text-xs text-slate-400 text-center" x-text="'Terdaftar pada: ' + detail.tanggal_daftar"></p>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 flex items-center gap-3">
            <svg class="h-5 w-5 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800 flex items-center gap-3">
            <svg class="h-5 w-5 text-red-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('error') }}
        </div>
    @endif
    @if(session('info'))
        <div class="rounded-xl border border-sky-200 bg-sky-50 p-4 text-sm text-sky-800 flex items-center gap-3">
            <svg class="h-5 w-5 text-sky-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('info') }}
        </div>
    @endif

    {{-- Filter & Control Panel --}}
    <div class="surface-card p-5">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-[var(--color-primary)]">Seleksi PPDB Siswa</h2>
                @if($selectedJurusanId > 0)
                    @php $selectedJurusan = $jurusans->firstWhere('id', $selectedJurusanId); @endphp
                    @if($selectedJurusan)
                        <p class="mt-1 text-sm text-slate-600">Kuota jurusan <strong>{{ $selectedJurusan->nama }}</strong>: {{ $selectedJurusan->kuota_ppdb }} siswa.</p>
                    @endif
                @else
                    <p class="mt-1 text-sm text-slate-600">Kuota per jurusan diatur secara individu berdasarkan nilai rata-rata tertinggi.</p>
                @endif
            </div>
            <form method="GET" class="flex flex-wrap items-center gap-2">
                <select name="jurusan_id" class="rounded-lg border-slate-300 text-sm">
                    <option value="0">Semua Jurusan</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected((int) $selectedJurusanId === (int) $jurusan->id)>{{ $jurusan->kode }}. {{ $jurusan->nama }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Semua Status</option>
                    <option value="pending" @selected($selectedStatus === 'pending')>Pending</option>
                    <option value="approved" @selected($selectedStatus === 'approved')>Disetujui</option>
                    <option value="revision_requested" @selected($selectedStatus === 'revision_requested')>Perlu Revisi</option>
                    <option value="rejected" @selected($selectedStatus === 'rejected')>Ditolak</option>
                </select>
                <button class="rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Terapkan</button>
            </form>
        </div>

        @if($selectedJurusanId > 0 && isset($selectedJurusan) && $selectedJurusan)
            <div class="mt-4 flex flex-wrap items-center justify-between gap-4 rounded-xl bg-slate-50 p-4 border border-slate-200">
                <form method="POST" action="{{ route('admin.ppdb.quota.update') }}" class="flex items-center gap-3">
                    @csrf
                    <input type="hidden" name="jurusan_id" value="{{ $selectedJurusan->id }}">
                    <div class="flex flex-col">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Ubah Kuota Jurusan</label>
                        <div class="mt-1 flex items-center gap-2">
                            <input type="number" name="kuota_ppdb" value="{{ $selectedJurusan->kuota_ppdb }}" class="w-24 rounded-lg border-slate-300 py-1.5 text-sm font-semibold" min="1" max="1000">
                            <button type="submit" class="rounded-lg bg-[var(--color-primary)] px-3 py-1.5 text-xs font-bold text-white hover:brightness-95 transition">Simpan Kuota</button>
                        </div>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.ppdb.siswa.approve-all-quota') }}" onsubmit="return confirm('Setujui semua pendaftar Pending yang masuk kuota jurusan ini?');" class="flex items-center">
                    @csrf
                    <input type="hidden" name="jurusan_id" value="{{ $selectedJurusan->id }}">
                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white shadow hover:bg-emerald-700 transition flex items-center gap-2">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        LULUSKAN SEMUA YANG MASUK KUOTA
                    </button>
                </form>
            </div>
        @else
            <div class="mt-4 rounded-xl bg-slate-50 p-4 border border-slate-200 text-xs text-slate-500 flex items-center gap-2">
                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Pilih jurusan dari filter untuk mengubah kuota atau meluluskan massal.
            </div>
        @endif

        <div class="mt-5 grid gap-3 md:grid-cols-2 xl:grid-cols-4">
            @forelse($jurusanStatistics as $stat)
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <p class="text-sm font-semibold text-[var(--color-primary)]">{{ $stat['jurusan']->kode }}. {{ $stat['jurusan']->nama }}</p>
                    <p class="mt-2 text-xs text-slate-500">Pendaftar: <span class="font-semibold text-slate-700">{{ number_format($stat['total']) }}</span></p>
                    <p class="mt-1 text-xs text-slate-500">Nilai Tertinggi: <span class="font-semibold text-slate-700">{{ number_format((float) $stat['top_score'], 2, ',', '.') }}</span></p>
                    <p class="mt-1 text-xs text-slate-500">Cutoff Kuota: <span class="font-semibold text-slate-700">{{ $stat['cutoff_score'] !== null ? number_format((float) $stat['cutoff_score'], 2, ',', '.') : '-' }}</span></p>
                    <p class="mt-1 text-xs text-slate-500">Masuk Kuota: <span class="font-semibold text-emerald-600">{{ number_format($stat['accepted_count']) }}</span></p>
                </div>
            @empty
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600 md:col-span-2 xl:col-span-4">Belum ada data nilai pendaftar siswa.</div>
            @endforelse
        </div>
    </div>

    {{-- ===== TABEL PENDAFTAR SISWA ===== --}}
    <div class="surface-card overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Daftar Pendaftar Siswa Baru</h3>
            <span class="text-xs text-slate-500">Total: {{ $studentRegistrations->total() }} pendaftar</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Peringkat</th>
                        <th class="px-4 py-3 font-semibold">Data Pendaftar</th>
                        <th class="px-4 py-3 font-semibold">Jurusan / Sub-Jurusan</th>
                        <th class="px-4 py-3 font-semibold">Nilai Rata-Rata</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($studentRegistrations as $item)
                        @php
                            $info = $rankingInfo[$item->id] ?? ['rank' => null, 'is_within_quota' => false, 'cutoff_score' => null];
                            $statusLabel = match($item->status) {
                                'approved'           => 'Disetujui',
                                'rejected'           => 'Ditolak',
                                'revision_requested' => 'Perlu Revisi',
                                default              => 'Menunggu',
                            };
                            $statusStyle = match($item->status) {
                                'approved'           => 'bg-emerald-100 text-emerald-700',
                                'rejected'           => 'bg-red-100 text-red-700',
                                'revision_requested' => 'bg-amber-100 text-amber-700',
                                default              => 'bg-slate-100 text-slate-600',
                            };

                            // Siapkan data JSON untuk modal detail
                            $detailData = [
                                'tipe'          => 'siswa',
                                'nama_lengkap'  => $item->nama_lengkap,
                                'email'         => $item->email,
                                'tempat_lahir'  => $item->tempat_lahir,
                                'tanggal_lahir' => optional($item->tanggal_lahir)->format('d M Y') ?? '-',
                                'alamat'        => $item->alamat,
                                'no_hp'         => $item->no_hp_siswa,
                                'no_hp_ortu'    => $item->no_hp_orang_tua,
                                'jurusan'       => $item->jurusan?->nama ?? '-',
                                'sub_jurusan'   => $item->subJurusan?->nama ?? '-',
                                'nilai_indonesia'  => number_format((float) $item->nilai_bahasa_indonesia, 2, ',', '.'),
                                'nilai_matematika' => number_format((float) $item->nilai_matematika, 2, ',', '.'),
                                'nilai_ipa'        => number_format((float) $item->nilai_ipa, 2, ',', '.'),
                                'nilai_inggris'    => number_format((float) $item->nilai_bahasa_inggris, 2, ',', '.'),
                                'nilai_rata_rata'  => number_format((float) $item->nilai_rata_rata, 2, ',', '.'),
                                'status'        => $item->status,
                                'status_label'  => $statusLabel,
                                'catatan'       => $item->catatan,
                                'reviewed_at'   => optional($item->reviewed_at)->format('d M Y H:i') ?? null,
                                'tanggal_daftar'=> optional($item->created_at)->format('d M Y H:i'),
                                'files'         => [
                                    ['label' => 'Pas Foto 3×4', 'url' => $item->foto ? asset('storage/' . $item->foto) : null],
                                    ['label' => 'Kartu Keluarga (KK)', 'url' => $item->file_kk ? asset('storage/' . $item->file_kk) : null],
                                    ['label' => 'Ijazah SMP / SKL', 'url' => $item->file_ijazah_smp ? asset('storage/' . $item->file_ijazah_smp) : null],
                                ],
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 py-3">
                                @if($info['rank'] !== null)
                                    <div class="font-bold text-[var(--color-primary)]">#{{ $info['rank'] }}</div>
                                    <div class="mt-1 inline-flex rounded-full px-2 py-0.5 text-xs font-semibold {{ $info['is_within_quota'] ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $info['is_within_quota'] ? 'Masuk Kuota' : 'Di Luar Kuota' }}
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $item->nama_lengkap }}</div>
                                <div class="text-xs text-slate-500">{{ $item->email }}</div>
                                <div class="mt-0.5 text-xs text-slate-400">HP: {{ $item->no_hp_siswa }}</div>
                                <div class="mt-0.5 text-xs text-slate-400">Daftar: {{ optional($item->created_at)->format('d M Y H:i') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-slate-700">{{ $item->jurusan?->nama ?? '-' }}</div>
                                <div class="text-xs text-slate-500">{{ $item->subJurusan?->nama ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-base font-bold text-[var(--color-primary)]">
                                    {{ $item->nilai_rata_rata !== null ? number_format((float) $item->nilai_rata_rata, 2, ',', '.') : '-' }}
                                </div>
                                @if($info['cutoff_score'] !== null)
                                    <div class="text-xs text-slate-500">Cutoff: {{ number_format((float) $info['cutoff_score'], 2, ',', '.') }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyle }}">{{ $statusLabel }}</span>
                                @if($item->reviewed_at)
                                    <div class="mt-1 text-xs text-slate-400">{{ optional($item->reviewed_at)->format('d M Y') }}</div>
                                @endif
                                @if($item->catatan)
                                    <p class="mt-1 text-xs text-slate-500 italic line-clamp-1">"{{ $item->catatan }}"</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5 items-center">
                                    <button type="button"
                                        @click="openDetail({{ Js::from($detailData) }})"
                                        title="Lihat Detail"
                                        class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    @if($item->status === 'pending' || $item->status === 'revision_requested')
                                        <button type="button"
                                            @click="openModal('approve', '{{ route('admin.ppdb.siswa.approve', $item) }}', '{{ addslashes($item->nama_lengkap) }}', false)"
                                            title="Setujui"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-emerald-100 text-emerald-700 hover:bg-emerald-200 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                        <button type="button"
                                            @click="openModal('revision', '{{ route('admin.ppdb.siswa.revision', $item) }}', '{{ addslashes($item->nama_lengkap) }}', true)"
                                            title="Minta Kirim Ulang"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-amber-100 text-amber-700 hover:bg-amber-200 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button type="button"
                                            @click="openModal('reject', '{{ route('admin.ppdb.siswa.reject', $item) }}', '{{ addslashes($item->nama_lengkap) }}', false)"
                                            title="Tolak"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    @elseif($item->status === 'approved')
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">✓ Disetujui</span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-red-50 px-2 py-1 text-xs font-semibold text-red-600">✗ Ditolak</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                                <div class="flex flex-col items-center gap-2">
                                    <svg class="h-8 w-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    <span>Belum ada pendaftar siswa untuk filter ini.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $studentRegistrations->links() }}
        </div>
    </div>

    {{-- ===== TABEL PENDAFTAR GURU ===== --}}
    <div class="surface-card overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-4 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Daftar Pendaftar Guru Baru</h3>
            <span class="text-xs text-slate-500">Total: {{ $teacherRegistrations->total() }} pendaftar</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama & Kontak</th>
                        <th class="px-4 py-3 font-semibold">Keahlian</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Daftar</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($teacherRegistrations as $item)
                        @php
                            $statusLabel = match($item->status) {
                                'approved'           => 'Disetujui',
                                'rejected'           => 'Ditolak',
                                'revision_requested' => 'Perlu Revisi',
                                default              => 'Menunggu',
                            };
                            $statusStyle = match($item->status) {
                                'approved'           => 'bg-emerald-100 text-emerald-700',
                                'rejected'           => 'bg-red-100 text-red-700',
                                'revision_requested' => 'bg-amber-100 text-amber-700',
                                default              => 'bg-slate-100 text-slate-600',
                            };

                            $guruDetailData = [
                                'tipe'          => 'guru',
                                'nama_lengkap'  => $item->nama_lengkap,
                                'email'         => $item->email,
                                'no_hp'         => $item->no_hp,
                                'nip'           => $item->nip,
                                'alamat'        => $item->alamat,
                                'keahlian'      => $item->keahlian_jurusan,
                                'status'        => $item->status,
                                'status_label'  => $statusLabel,
                                'catatan'       => $item->catatan,
                                'reviewed_at'   => optional($item->reviewed_at)->format('d M Y H:i') ?? null,
                                'tanggal_daftar'=> optional($item->created_at)->format('d M Y H:i'),
                                'files'         => [
                                    ['label' => 'KTP', 'url' => $item->file_ktp ? asset('storage/' . $item->file_ktp) : null],
                                    ['label' => 'Ijazah Terakhir', 'url' => $item->file_ijazah ? asset('storage/' . $item->file_ijazah) : null],
                                ],
                            ];
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">{{ $item->nama_lengkap }}</div>
                                <div class="text-xs text-slate-500">{{ $item->email }}</div>
                                <div class="mt-0.5 text-xs text-slate-400">HP: {{ $item->no_hp }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="text-slate-700">{{ $item->keahlian_jurusan }}</div>
                                @if($item->nip)
                                    <div class="text-xs text-slate-400">NIP: {{ $item->nip }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ optional($item->created_at)->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyle }}">{{ $statusLabel }}</span>
                                @if($item->catatan)
                                    <p class="mt-1 text-xs text-slate-500 italic line-clamp-1">"{{ $item->catatan }}"</p>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5 items-center">
                                    <button type="button"
                                        @click="openDetail({{ Js::from($guruDetailData) }})"
                                        title="Lihat Detail"
                                        class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    @if($item->status === 'pending' || $item->status === 'revision_requested')
                                        <button type="button"
                                            @click="openModal('approve', '{{ route('admin.ppdb.guru.approve', $item) }}', '{{ addslashes($item->nama_lengkap) }}', false)"
                                            title="Setujui"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-emerald-100 text-emerald-700 hover:bg-emerald-200 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                        <button type="button"
                                            @click="openModal('revision', '{{ route('admin.ppdb.guru.revision', $item) }}', '{{ addslashes($item->nama_lengkap) }}', true)"
                                            title="Minta Kirim Ulang"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-amber-100 text-amber-700 hover:bg-amber-200 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button type="button"
                                            @click="openModal('reject', '{{ route('admin.ppdb.guru.reject', $item) }}', '{{ addslashes($item->nama_lengkap) }}', false)"
                                            title="Tolak"
                                            class="inline-flex items-center justify-center h-8 w-8 rounded-lg bg-red-100 text-red-700 hover:bg-red-200 transition">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    @elseif($item->status === 'approved')
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2 py-1 text-xs font-semibold text-emerald-700">✓ Disetujui</span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded-lg bg-red-50 px-2 py-1 text-xs font-semibold text-red-600">✗ Ditolak</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada pendaftar guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $teacherRegistrations->links() }}</div>
    </div>

</div>
@endsection
