@extends('layouts.dashboard')
@section('title', 'Reset Sistem')
@section('heading', 'Reset & Pengaturan Ulang Sistem')
@section('sidebar') @include('admin.partials.sidebar') @endsection

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Notifikasi Sukses / Error -->
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Reset Berhasil!</p>
                <p class="text-sm text-emerald-700 mt-0.5">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Gagal Melakukan Reset</p>
                <p class="text-sm text-rose-700 mt-0.5">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-rose-800 shadow-sm flex items-start gap-3">
            <svg class="h-5 w-5 text-rose-600 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <p class="font-semibold">Kesalahan Validasi</p>
                <ul class="list-disc list-inside text-sm text-rose-700 mt-1 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Banner Peringatan Utama -->
    <div class="rounded-2xl border border-amber-200 bg-amber-50/70 p-6 shadow-sm">
        <div class="flex gap-4">
            <div class="p-3 bg-amber-100 rounded-xl text-amber-800 h-fit">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <h3 class="text-base font-bold text-amber-900">Perhatian: Tindakan Ini Tidak Dapat Dibatalkan</h3>
                <p class="mt-1 text-sm text-amber-800 leading-relaxed">
                    Fitur ini dirancang khusus untuk mengosongkan data transaksi, operasional, dan riwayat aktivitas sekolah (misalnya saat memasuki Tahun Ajaran Baru) agar sistem tampak bersih seperti pertama kali diluncurkan.
                </p>
                <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold">
                    <span class="text-emerald-700 flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                        Akun Pengguna Aman (Admin, Guru, Siswa tetap bisa login)
                    </span>
                    <span class="text-emerald-700 flex items-center gap-1.5">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                        Data Master Tetap Utuh (Jurusan, Kelas, Mata Pelajaran)
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pengaturan Reset -->
    <form action="{{ route('admin.reset-sistem.reset') }}" method="POST" class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100 space-y-6">
        @csrf
        <div>
            <h3 class="text-base font-bold text-slate-900">Pilih Kategori Data untuk Dikosongkan:</h3>
            <p class="text-xs text-slate-500 mt-0.5">Centang kategori data operasional yang ingin Anda reset menjadi semula.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2">
            <!-- Akademik -->
            <label class="relative flex items-start p-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100/50 cursor-pointer transition">
                <div class="flex items-center h-5">
                    <input type="checkbox" name="categories[]" value="akademik" checked class="h-4.5 w-4.5 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                </div>
                <div class="ml-3 text-sm">
                    <span class="font-bold text-slate-800">Nilai & Tugas Akademik</span>
                    <span class="block text-xs text-slate-500 mt-1">Mengosongkan semua data nilai akhir siswa, tugas kelas, dan file pengumpulan tugas dari siswa.</span>
                </div>
            </label>

            <!-- Jadwal & Presensi -->
            <label class="relative flex items-start p-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100/50 cursor-pointer transition">
                <div class="flex items-center h-5">
                    <input type="checkbox" name="categories[]" value="jadwal_presensi" checked class="h-4.5 w-4.5 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                </div>
                <div class="ml-3 text-sm">
                    <span class="font-bold text-slate-800">Jadwal & Presensi Mengajar</span>
                    <span class="block text-xs text-slate-500 mt-1">Menghapus jadwal mengajar guru, agenda pertemuan kelas, sesi absensi, dan data kehadiran siswa.</span>
                </div>
            </label>

            <!-- Kelas & Wali Kelas -->
            <label class="relative flex items-start p-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100/50 cursor-pointer transition">
                <div class="flex items-center h-5">
                    <input type="checkbox" name="categories[]" value="kelas_siswa" checked class="h-4.5 w-4.5 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                </div>
                <div class="ml-3 text-sm">
                    <span class="font-bold text-slate-800">Penempatan Kelas & Pengurus</span>
                    <span class="block text-xs text-slate-500 mt-1">Mengeluarkan siswa dari kelas aktif, mereset penugasan Wali Kelas, serta struktur organisasi kelas (Ketua, dll).</span>
                </div>
            </label>

            <!-- Keuangan -->
            <label class="relative flex items-start p-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100/50 cursor-pointer transition">
                <div class="flex items-center h-5">
                    <input type="checkbox" name="categories[]" value="keuangan" checked class="h-4.5 w-4.5 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                </div>
                <div class="ml-3 text-sm">
                    <span class="font-bold text-slate-800">Tagihan & Riwayat Keuangan</span>
                    <span class="block text-xs text-slate-500 mt-1">Menghapus seluruh tagihan sekolah (SPP, dll) serta riwayat transaksi/pembayaran siswa.</span>
                </div>
            </label>

            <!-- PPDB -->
            <label class="relative flex items-start p-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100/50 cursor-pointer transition">
                <div class="flex items-center h-5">
                    <input type="checkbox" name="categories[]" value="ppdb" checked class="h-4.5 w-4.5 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                </div>
                <div class="ml-3 text-sm">
                    <span class="font-bold text-slate-800">Pendaftaran PPDB & Akun Guru</span>
                    <span class="block text-xs text-slate-500 mt-1">Menghapus riwayat calon siswa baru yang mendaftar melalui PPDB dan registrasi guru baru yang pending.</span>
                </div>
            </label>

            <!-- Pencapaian -->
            <label class="relative flex items-start p-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100/50 cursor-pointer transition">
                <div class="flex items-center h-5">
                    <input type="checkbox" name="categories[]" value="pencapaian" checked class="h-4.5 w-4.5 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                </div>
                <div class="ml-3 text-sm">
                    <span class="font-bold text-slate-800">Prestasi & Pencapaian Siswa</span>
                    <span class="block text-xs text-slate-500 mt-1">Menghapus data pencapaian, sertifikat penghargaan, dan catatan prestasi siswa di website.</span>
                </div>
            </label>
        </div>

        <div class="border-t border-slate-100 pt-6 space-y-4">
            <div>
                <label for="confirmation" class="block text-sm font-bold text-slate-800">Konfirmasi Tindakan:</label>
                <p class="text-xs text-slate-500 mt-0.5">Ketik kata <span class="font-mono font-bold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded">RESET</span> pada kotak di bawah ini untuk mengonfirmasi bahwa Anda yakin.</p>
            </div>
            
            <input type="text" name="confirmation" id="confirmation" placeholder="Ketik kata RESET disini" required autocomplete="off"
                class="w-full max-w-md rounded-xl border-slate-300 focus:border-rose-500 focus:ring-rose-500 text-sm font-mono tracking-widest placeholder:tracking-normal placeholder:font-sans">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="rounded-xl bg-rose-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-500 focus:ring-offset-2 transition">
                Eksekusi Reset Sekarang
            </button>
            <a href="{{ route('admin.dashboard') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
