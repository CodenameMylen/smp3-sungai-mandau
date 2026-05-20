@extends('layouts.public')
@section('title', 'Form Pendaftaran PPDB Siswa')
@section('content')
@php
    $hasErrors  = isset($errors) && $errors->any();
    $hasSuccess = session('success');
    $subJurusanJson = $jurusans->map(fn($j) => [
        'id'   => $j->id,
        'subs' => $j->subJurusans->map(fn($s) => ['id' => $s->id, 'nama' => $s->nama])->values(),
    ])->keyBy('id')->toJson();
    
    // Check if this is a revision
    $isRevision = isset($registration) && $registration->status === 'revision_requested';
@endphp
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    selectedJurusanId: '{{ old('jurusan_id', $registration->jurusan_id ?? $jurusans->first()?->id) }}',
    subJurusans: {{ $subJurusanJson }},
    get filteredSubs() {
        return this.subJurusans[this.selectedJurusanId] ? this.subJurusans[this.selectedJurusanId].subs : [];
    }
}">

    <!-- Alerts -->
    @if($hasSuccess)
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

    @if($hasErrors)
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Kesalahan Formulir</p>
                <ul class="list-disc list-inside text-sm text-rose-700 mt-1 space-y-1">
                    @foreach(isset($errors) ? $errors->all() : [] as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    @if($isRevision)
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-6 text-amber-800 shadow-sm">
            <h3 class="text-lg font-bold flex items-center gap-2">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                Perlu Revisi Pendaftaran
            </h3>
            <p class="mt-2 text-sm">Admin meminta Anda memperbaiki data pendaftaran. Silakan periksa kembali form di bawah ini dan unggah ulang berkas jika diperlukan.</p>
            <div class="mt-3 rounded-lg bg-white/60 p-4 border border-amber-200/50">
                <p class="text-xs font-bold uppercase tracking-wider opacity-70 mb-1">Catatan Admin:</p>
                <p class="text-sm italic font-medium leading-relaxed">"{{ $registration->catatan }}"</p>
            </div>
        </div>
    @endif

    <!-- Formulir Pendaftaran PPDB -->
    <div class="rounded-2xl bg-white p-6 md:p-8 shadow-sm border border-slate-100 space-y-8">
        <div class="border-b border-slate-100 pb-4 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 font-sans">{{ $isRevision ? 'Revisi Formulir Pendaftaran Siswa' : 'Formulir Pendaftaran Siswa Baru' }}</h2>
                <p class="text-sm text-slate-500 mt-1">Lengkapi data diri dan lampirkan file berkas asli secara lengkap di bawah ini.</p>
            </div>
            <a href="{{ route('pendaftar.dashboard') }}" class="text-sm font-semibold text-slate-500 hover:text-[var(--color-primary)]">Kembali</a>
        </div>

        <form method="POST" action="{{ route('pendaftar.daftar-siswa.store') }}" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- Section 1: Informasi Pribadi -->
            <div class="space-y-4">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--color-primary)]">1. Informasi Pribadi</h3>
                <div class="grid gap-4 md:grid-cols-2">
                    <div class="space-y-1">
                        <label for="nama_lengkap" class="text-xs font-semibold text-slate-700">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $registration->nama_lengkap ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="email" class="text-xs font-semibold text-slate-700">Alamat Email</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $registration->email ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="tempat_lahir" class="text-xs font-semibold text-slate-700">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir', $registration->tempat_lahir ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="tanggal_lahir" class="text-xs font-semibold text-slate-700">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir', $registration->tanggal_lahir ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="no_hp_siswa" class="text-xs font-semibold text-slate-700">No. HP Siswa</label>
                        <input type="text" name="no_hp_siswa" id="no_hp_siswa" value="{{ old('no_hp_siswa', $registration->no_hp_siswa ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1">
                        <label for="no_hp_orang_tua" class="text-xs font-semibold text-slate-700">No. HP Orang Tua / Wali</label>
                        <input type="text" name="no_hp_orang_tua" id="no_hp_orang_tua" value="{{ old('no_hp_orang_tua', $registration->no_hp_orang_tua ?? '') }}" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">
                    </div>
                    <div class="space-y-1 md:col-span-2">
                        <label for="alamat" class="text-xs font-semibold text-slate-700">Alamat Lengkap</label>
                        <textarea name="alamat" id="alamat" rows="3" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]">{{ old('alamat', $registration->alamat ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Section 2: Pilihan Jurusan -->
            <div class="space-y-4 pt-6 border-t border-slate-100">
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
                                <option :value="sub.id" x-text="sub.nama" :selected="sub.id == '{{ old('sub_jurusan_id', $registration->sub_jurusan_id ?? '') }}'"></option>
                            </template>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 3: Nilai Rapor -->
            <div class="space-y-4 pt-6 border-t border-slate-100">
                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--color-primary)]">3. Nilai Rapor Semester Terakhir</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Masukkan nilai antara <strong>0 – 100</strong>, boleh berkoma hingga 2 angka di belakang koma (contoh: <em>87,50</em>)</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4">
                    @php
                        $grades = [
                            ['id' => 'nilai_bahasa_indonesia', 'label' => 'Bahasa Indonesia'],
                            ['id' => 'nilai_matematika',       'label' => 'Matematika'],
                            ['id' => 'nilai_ipa',              'label' => 'IPA'],
                            ['id' => 'nilai_bahasa_inggris',   'label' => 'Bahasa Inggris'],
                        ];
                    @endphp
                    @foreach($grades as $field)
                    <div class="space-y-1">
                        <label for="{{ $field['id'] }}" class="text-xs font-semibold text-slate-700">{{ $field['label'] }}</label>
                        <div class="relative">
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="100"
                                name="{{ $field['id'] }}"
                                id="{{ $field['id'] }}"
                                value="{{ old($field['id'], isset($registration) ? number_format((float) $registration->{$field['id']}, 2, '.', '') : '') }}"
                                required
                                placeholder="0.00"
                                oninput="clampNilai(this)"
                                onblur="formatNilai(this)"
                                class="w-full rounded-xl border-slate-300 pr-14 text-sm focus:ring-[var(--color-primary)] focus:border-[var(--color-primary)]"
                            >
                            <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">/ 100</span>
                        </div>
                        <p id="{{ $field['id'] }}_err" class="hidden text-xs text-red-500 mt-0.5">Nilai harus antara 0 – 100</p>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Section 4: Berkas Persyaratan -->
            <div class="space-y-4 pt-6 border-t border-slate-100">
                <h3 class="text-sm font-bold uppercase tracking-wider text-[var(--color-primary)]">4. Upload Berkas Lampiran</h3>
                @if($isRevision)
                    <p class="text-xs text-amber-700 bg-amber-50 p-3 rounded-lg border border-amber-200">Kosongkan file jika tidak ingin mengubah berkas yang sudah diunggah sebelumnya.</p>
                @endif
                <div class="grid gap-6 md:grid-cols-3">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Pas Foto Resmi 3x4 (JPG/PNG)</label>
                        <input type="file" name="foto" {{ !isset($registration) ? 'required' : '' }} class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                        @if(isset($registration) && $registration->foto)
                            <p class="mt-2 text-xs text-emerald-600 font-medium">✓ Sudah diunggah</p>
                        @endif
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Kartu Keluarga (PDF/JPG)</label>
                        <input type="file" name="file_kk" {{ !isset($registration) ? 'required' : '' }} class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                        @if(isset($registration) && $registration->file_kk)
                            <p class="mt-2 text-xs text-emerald-600 font-medium">✓ Sudah diunggah</p>
                        @endif
                    </div>
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-slate-700 block mb-1">Ijazah SMP / SKL (PDF/JPG)</label>
                        <input type="file" name="file_ijazah_smp" {{ !isset($registration) ? 'required' : '' }} class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                        @if(isset($registration) && $registration->file_ijazah_smp)
                            <p class="mt-2 text-xs text-emerald-600 font-medium">✓ Sudah diunggah</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
                <button type="submit" class="rounded-xl bg-[var(--color-primary)] hover:bg-slate-800 px-6 py-3 text-sm font-bold text-white shadow-sm transition">
                    {{ $isRevision ? 'Kirim Ulang Pendaftaran' : 'Submit Pendaftaran' }}
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
/**
 * clampNilai — dipanggil setiap kali user mengetik di input nilai.
 */
function clampNilai(input) {
    let raw = input.value;

    if (raw.includes('.')) {
        const parts = raw.split('.');
        raw = parts[0] + '.' + parts[1].slice(0, 2);
        input.value = raw;
    }

    const val = parseFloat(raw);
    const errEl = document.getElementById(input.id + '_err');

    if (!isNaN(val)) {
        if (val > 100) {
            input.value = '100.00';
            input.classList.add('border-red-400', 'ring-red-300');
            if (errEl) { errEl.classList.remove('hidden'); errEl.textContent = 'Nilai maksimal adalah 100.'; }
        } else if (val < 0) {
            input.value = '0';
            input.classList.add('border-red-400', 'ring-red-300');
            if (errEl) { errEl.classList.remove('hidden'); errEl.textContent = 'Nilai minimal adalah 0.'; }
        } else {
            input.classList.remove('border-red-400', 'ring-red-300');
            if (errEl) errEl.classList.add('hidden');
        }
    } else {
        input.classList.remove('border-red-400', 'ring-red-300');
        if (errEl) errEl.classList.add('hidden');
    }
}

function formatNilai(input) {
    const val = parseFloat(input.value);
    if (!isNaN(val) && input.value !== '') {
        const clamped = Math.min(100, Math.max(0, val));
        input.value = clamped.toFixed(2);
    }
}
</script>
@endpush
