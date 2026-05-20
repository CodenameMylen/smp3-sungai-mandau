@extends('layouts.public')
@section('title', 'Data PPDB Siswa')
@section('content')
<div x-data="{
    showRegisterForm: {{ ($errors->any() || session('success')) ? 'true' : 'false' }},
    selectedJurusanId: '{{ old('jurusan_id', $jurusans->first()?->id) }}',
    subJurusans: {{ $jurusans->map(fn($j) => ['id' => $j->id, 'subs' => $j->subJurusans->map(fn($s) => ['id' => $s->id, 'nama' => $s->nama])])->keyBy('id')->toJson() }},
    get filteredSubs() {
        return this.subJurusans[this.selectedJurusanId] ? this.subJurusans[this.selectedJurusanId].subs : [];
    }
}" class="space-y-6">

    <!-- Alerts -->
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Pendaftaran Berhasil!</p>
                <p class="text-sm text-emerald-700 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Kesalahan Pendaftaran</p>
                <ul class="list-disc list-inside text-sm text-rose-700 mt-1 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">Pendaftaran PPDB Masuk Sekolah</span>
                <h1 class="mt-2 text-2xl font-bold text-[var(--color-primary)]">Data PPDB Siswa Terdaftar</h1>
                <p class="mt-1 text-sm text-slate-600">Halaman ini khusus untuk pendaftaran PPDB calon siswa baru serta menampilkan nilai seleksi pendaftar.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" @click="showRegisterForm = !showRegisterForm"
                    class="rounded-xl bg-[var(--color-primary)] hover:bg-slate-800 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition">
                    <span x-text="showRegisterForm ? 'Tutup Form Pendaftaran' : 'Daftar PPDB Sekarang'"></span>
                </button>
                <form method="GET" action="{{ route('daftar-siswa.create') }}">
                    <select name="ranking_jurusan_id" class="rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]" onchange="this.form.submit()">
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}" @selected((int) $selectedRankingJurusanId === (int) $jurusan->id)>{{ $jurusan->kode }}. {{ $jurusan->nama }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- Formulir Pendaftaran PPDB -->
    <div x-cloak x-show="showRegisterForm" x-collapse
        class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100 space-y-6">
        <div class="border-b border-slate-100 pb-4">
            <h2 class="text-xl font-bold text-slate-900 font-sans">Formulir Pendaftaran Siswa Baru (PPDB)</h2>
            <p class="text-xs text-slate-500 mt-1">Lengkapi data diri dan lampirkan file berkas asli secara lengkap di bawah ini.</p>
        </div>

        <form method="POST" action="{{ route('daftar-siswa.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Section 1: Informasi Pribadi -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--color-primary)]">1. Informasi Pribadi</h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-1">
                        <label for="nama_lengkap" class="text-xs font-semibold text-slate-700">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="email" class="text-xs font-semibold text-slate-700">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="tempat_lahir" class="text-xs font-semibold text-slate-700">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="tanggal_lahir" class="text-xs font-semibold text-slate-700">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="no_hp_siswa" class="text-xs font-semibold text-slate-700">No. HP Siswa</label>
                        <input type="text" name="no_hp_siswa" id="no_hp_siswa" value="{{ old('no_hp_siswa') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="no_hp_orang_tua" class="text-xs font-semibold text-slate-700">No. HP Orang Tua / Wali</label>
                        <input type="text" name="no_hp_orang_tua" id="no_hp_orang_tua" value="{{ old('no_hp_orang_tua') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1 md:col-span-2">
                        <label for="alamat" class="text-xs font-semibold text-slate-700">Alamat Lengkap</label>
                        <textarea name="alamat" id="alamat" rows="3" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 2: Pilihan Jurusan -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--color-primary)]">2. Peminatan Kejuruan</h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-1">
                        <label for="jurusan_id" class="text-xs font-semibold text-slate-700">Pilih Jurusan Utama</label>
                        <select name="jurusan_id" id="jurusan_id" x-model="selectedJurusanId" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}">{{ $jurusan->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-1">
                        <label for="sub_jurusan_id" class="text-xs font-semibold text-slate-700">Pilih Konsentrasi Keahlian (Sub-Jurusan)</label>
                        <select name="sub_jurusan_id" id="sub_jurusan_id" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                            <template x-for="sub in filteredSubs" :key="sub.id">
                                <option :value="sub.id" x-text="sub.nama" :selected="sub.id == '{{ old('sub_jurusan_id') }}'"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 3: Nilai Rapor -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--color-primary)]">3. Nilai Rapor Semester Terakhir (Skala 0-100)</h3>
                <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4">
                    <div class="space-y-1">
                        <label for="nilai_bahasa_indonesia" class="text-xs font-semibold text-slate-700">Bahasa Indonesia</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_bahasa_indonesia" id="nilai_bahasa_indonesia" value="{{ old('nilai_bahasa_indonesia') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="nilai_matematika" class="text-xs font-semibold text-slate-700">Matematika</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_matematika" id="nilai_matematika" value="{{ old('nilai_matematika') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="nilai_ipa" class="text-xs font-semibold text-slate-700">IPA</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_ipa" id="nilai_ipa" value="{{ old('nilai_ipa') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="nilai_bahasa_inggris" class="text-xs font-semibold text-slate-700">Bahasa Inggris</label>
                        <input type="number" step="0.01" min="0" max="100" name="nilai_bahasa_inggris" id="nilai_bahasa_inggris" value="{{ old('nilai_bahasa_inggris') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                </div>
            </div>

            <!-- Section 4: Berkas Persyaratan -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--color-primary)]">4. Upload Berkas Lampiran</h3>
                <div class="grid gap-4 md:grid-cols-3">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Pas Foto Resmi 3x4 (JPG/PNG, Max 2MB)</label>
                        <input type="file" name="foto" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Kartu Keluarga (PDF/JPG, Max 4MB)</label>
                        <input type="file" name="file_kk" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Ijazah SMP / SKL (PDF/JPG, Max 4MB)</label>
                        <input type="file" name="file_ijazah_smp" required class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="rounded-xl bg-[var(--color-primary)] hover:bg-slate-800 px-6 py-3 text-sm font-bold text-white shadow-sm transition">
                    Submit Pendaftaran
                </button>
                <button type="button" @click="showRegisterForm = false" class="rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Batal
                </button>
            </div>
        </form>
    </div>

    <!-- Ringkasan Seleksi Jurusan -->
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <h2 class="text-xl font-semibold text-[var(--color-primary)]">Ringkasan Seleksi Jurusan</h2>
        <p class="mt-1 text-sm text-slate-600">Kuota per jurusan: {{ $kuotaPerJurusan }} siswa dengan nilai rata-rata tertinggi.</p>

        <div class="mt-4 grid gap-3 lg:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Pendaftar Jurusan</p>
                <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ number_format($totalPendaftarJurusan) }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Kuota Diterima</p>
                <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ number_format($kuotaPerJurusan) }}</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Nilai Batas Sementara</p>
                <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ $nilaiBatasLolos !== null ? number_format($nilaiBatasLolos, 2, ',', '.') : '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Peringkat Sementara -->
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <h2 class="text-xl font-semibold text-[var(--color-primary)]">Peringkat Sementara (Top {{ $kuotaPerJurusan }})</h2>
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Peringkat</th>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Rata-Rata</th>
                        <th class="px-4 py-3 font-semibold">Indonesia</th>
                        <th class="px-4 py-3 font-semibold">Matematika</th>
                        <th class="px-4 py-3 font-semibold">IPA</th>
                        <th class="px-4 py-3 font-semibold">Inggris</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($rankedRegistrations as $index => $registration)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-[var(--color-primary)]">#{{ $index + 1 }}</td>
                            <td class="px-4 py-3">{{ $registration->nama_lengkap }}</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format((float) $registration->nilai_rata_rata, 2, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ number_format((float) $registration->nilai_bahasa_indonesia, 2, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ number_format((float) $registration->nilai_matematika, 2, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ number_format((float) $registration->nilai_ipa, 2, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ number_format((float) $registration->nilai_bahasa_inggris, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada data ranking untuk jurusan ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Semua Siswa Terdaftar -->
    <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <h2 class="text-xl font-semibold text-[var(--color-primary)]">Semua Siswa Terdaftar & Nilai</h2>
        <div class="mt-5 overflow-x-auto rounded-xl border border-slate-200">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-slate-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nama</th>
                        <th class="px-4 py-3 font-semibold">Jurusan</th>
                        <th class="px-4 py-3 font-semibold">Sub-Jurusan</th>
                        <th class="px-4 py-3 font-semibold">Rata-Rata</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($registeredStudents as $registration)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-slate-800">{{ $registration->nama_lengkap }}</td>
                            <td class="px-4 py-3">{{ $registration->jurusan?->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $registration->subJurusan?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 font-semibold text-[var(--color-primary)]">{{ number_format((float) $registration->nilai_rata_rata, 2, ',', '.') }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $registration->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($registration->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ optional($registration->created_at)->format('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data siswa terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $registeredStudents->links() }}
        </div>
    </div>
</div>
@endsection
