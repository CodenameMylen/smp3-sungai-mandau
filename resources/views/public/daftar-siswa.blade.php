@extends('layouts.public')
@section('title', 'Data PPDB Siswa')
@section('content')
<section class="space-y-6">
    <div class="rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">Pendaftaran PPDB Masuk Sekolah</span>
                <h1 class="mt-2 text-2xl font-semibold text-[var(--color-primary)]">Data PPDB Siswa Terdaftar</h1>
                <p class="mt-2 text-sm text-slate-600">Halaman ini khusus untuk pendaftaran PPDB calon siswa baru yang akan masuk ke sekolah, serta menampilkan nilai seleksi pendaftar.</p>
            </div>
            <form method="GET" action="{{ route('daftar-siswa.create') }}">
                <select name="ranking_jurusan_id" class="rounded-lg border-slate-300 text-sm" onchange="this.form.submit()">
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id }}" @selected((int) $selectedRankingJurusanId === (int) $jurusan->id)>{{ $jurusan->kode }}. {{ $jurusan->nama }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm">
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

    <div class="rounded-2xl bg-white p-6 shadow-sm">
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

    <div class="rounded-2xl bg-white p-6 shadow-sm">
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
</section>
@endsection
