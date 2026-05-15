@extends('layouts.dashboard')
@section('title', 'Absensi Siswa')
@section('heading', 'Absensi')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 lg:grid-cols-2">
    <div class="surface-card p-5 lg:col-span-2">
        <h3 class="font-semibold text-[var(--color-primary)]">Informasi Kelas Absensi</h3>
        <p class="mt-2 text-sm text-slate-700">
            Kelas Anda:
            <span class="font-semibold text-slate-900">{{ $kelasSaya ?: 'Belum terhubung ke kelas' }}</span>
        </p>
        <p class="mt-1 text-sm text-slate-600">
            Absensi hanya tampil jika guru membuka sesi untuk kelas yang sama.
        </p>
        @if($sesiTerbuka->isEmpty())
            <p class="mt-2 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-700">
                Belum ada sesi terbuka untuk kelas Anda saat ini.
                @if($sesiTerbukaKelasLain > 0)
                    Saat ini ada {{ $sesiTerbukaKelasLain }} sesi terbuka di kelas lain.
                @endif
            </p>
        @endif
    </div>

    <div class="surface-card p-5 lg:col-span-2">
        <h3 class="font-semibold text-[var(--color-primary)]">Mata Pelajaran Anda</h3>
        <div class="mt-3 flex flex-wrap gap-2">
            @forelse($mapelSaya as $mapel)
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $mapel->nama }}</span>
            @empty
                <span class="text-sm text-slate-500">Belum ada mata pelajaran yang memiliki sesi absensi aktif.</span>
            @endforelse
        </div>
    </div>

    <div class="surface-card p-5">
        <h3 class="font-semibold text-[var(--color-primary)]">Sesi Absensi Kelas Anda</h3>
        @forelse($sesiTerbuka as $sesi)
            <div class="mt-3 rounded-xl border border-slate-200 p-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $sesi->teacherSubjectClass?->subject?->nama ?? '-' }}</p>
                        <p class="text-xs text-slate-500">{{ $sesi->teacherSubjectClass?->schoolClass?->nama ?? '-' }} | Guru: {{ $sesi->teacherSubjectClass?->teacher?->user?->name ?? '-' }}</p>
                    </div>
                    <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold
                        {{ $sesi->status_absensi === 'berlangsung' ? 'bg-emerald-100 text-emerald-700' : ($sesi->status_absensi === 'terjadwal' ? 'bg-amber-100 text-amber-700' : ($sesi->status_absensi === 'tercatat' ? 'bg-sky-100 text-sky-700' : ($sesi->status_absensi === 'libur' ? 'bg-rose-100 text-rose-700' : 'bg-rose-100 text-rose-700'))) }}">
                        {{ $sesi->status_absensi === 'berlangsung' ? 'Sedang Berlangsung' : ($sesi->status_absensi === 'terjadwal' ? 'Terjadwal' : ($sesi->status_absensi === 'tercatat' ? 'Sudah Absen' : ($sesi->status_absensi === 'libur' ? 'Hari Libur' : 'Terlewat'))) }}
                    </span>
                </div>

                <div class="mt-2 space-y-1 text-xs text-slate-600">
                    <p>Absensi dibuka: {{ optional($sesi->dibuka_pada)->format('d M Y H:i') ?? '-' }}</p>
                    <p>Batas tutup: {{ optional($sesi->ditutup_pada)->format('d M Y H:i') ?? '-' }}</p>
                    @if($sesi->attendance_saya)
                        <p>Anda absen pada: {{ optional($sesi->attendance_saya->created_at)->format('d M Y H:i') ?? '-' }}</p>
                    @endif
                </div>

                @if($sesi->bisa_absen)
                    <form method="POST" action="{{ route('siswa.absensi.store', $sesi) }}" class="mt-3">
                        @csrf
                        <button class="btn-brand rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">
                            Absen Sekarang
                        </button>
                    </form>
                @elseif($sesi->status_absensi === 'terjadwal')
                    <p class="mt-3 text-sm text-amber-700">Sesi belum dimulai. Tombol absensi aktif saat jam buka.</p>
                @elseif($sesi->status_absensi === 'tercatat')
                    <p class="mt-3 text-sm text-sky-700">Absensi Anda sudah direkam.</p>
                @elseif($sesi->status_absensi === 'libur')
                    <p class="mt-3 text-sm text-rose-700">Hari libur {{ $sesi->holiday_info?->nama ? ': '.$sesi->holiday_info->nama : '' }}. Absensi tidak dibuka.</p>
                @else
                    <p class="mt-3 text-sm text-rose-700">Batas waktu absensi terlewat. Status tercatat sebagai Alfa.</p>
                @endif
            </div>
        @empty
            <p class="mt-3 text-sm text-slate-500">Belum ada sesi absensi terbuka untuk kelas Anda.</p>
        @endforelse
    </div>

    <div class="surface-card p-5">
        <h3 class="font-semibold text-[var(--color-primary)]">Riwayat Absensi</h3>
        @forelse($riwayat as $absen)
            <div class="mt-2 border-b border-slate-200 pb-2 text-sm">
                <p class="font-semibold text-slate-900">{{ strtoupper($absen->status) }} - {{ $absen->attendanceSession?->teacherSubjectClass?->subject?->nama ?? '-' }}</p>
                <p class="text-xs text-slate-500">
                    {{ optional($absen->created_at)->format('d M Y H:i') }}
                    @if($absen->keterangan)
                        | {{ $absen->keterangan }}
                    @endif
                </p>
            </div>
        @empty
            <p class="mt-3 text-sm text-slate-500">Belum ada riwayat absensi.</p>
        @endforelse
        <div class="mt-4">{{ $riwayat->links() }}</div>
    </div>
</div>
@endsection
