@extends('layouts.dashboard')
@section('title', 'Detail Mata Pelajaran')
@section('heading', 'Detail Jadwal, Absensi & Tugas')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 lg:grid-cols-3">
    <div class="surface-card p-5 lg:col-span-2">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Mata Pelajaran</p>
        <h2 class="mt-2 text-xl font-bold text-[var(--color-primary)]">{{ $jadwal->subject?->nama ?? '-' }}</h2>
        <p class="mt-1 text-sm text-slate-600">Kode: {{ $jadwal->subject?->kode ?? '-' }} | Guru: {{ $jadwal->teacher?->user?->name ?? '-' }}</p>
        <p class="mt-1 text-sm text-slate-600">Kelas: {{ $jadwal->kelas_label ?? ($jadwal->schoolClass?->nama ?? '-') }} | Semester: {{ ucfirst($jadwal->semester) }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Ringkasan Progress</p>
        <p class="mt-2 text-sm text-slate-600">Total pertemuan: <span class="font-semibold text-slate-900">{{ $pertemuanSummary['total'] }}</span></p>
        <p class="mt-1 text-sm text-emerald-700">Sudah hadir: {{ $pertemuanSummary['hadir'] }}</p>
        <p class="mt-1 text-sm text-amber-700">Belum absen/terlewat: {{ $pertemuanSummary['belum_absen'] }}</p>
        <p class="mt-4 text-sm text-slate-600">Tugas terkumpul: <span class="font-semibold text-slate-900">{{ $pertemuanSummary['tugas_terkumpul'] }}/{{ $pertemuanSummary['total_tugas'] }}</span></p>
        <p class="mt-1 text-sm text-emerald-700">Tepat waktu: {{ (int) ($submissionStats->tepat_waktu ?? 0) }}</p>
        <p class="mt-1 text-sm text-rose-700">Terlambat: {{ (int) ($submissionStats->terlambat ?? 0) }}</p>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h3 class="text-lg font-bold text-[var(--color-primary)]">Jadwal Kelas</h3>
    <div class="mt-4 grid gap-3 md:grid-cols-2">
        @forelse($jadwal->schedules as $schedule)
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="text-sm font-semibold text-slate-900">{{ $labelHari[$schedule->hari_ke] ?? '-' }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $schedule->ruangan ?: '-' }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada jadwal untuk mapel ini.</p>
        @endforelse
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <div class="flex items-center justify-between gap-3">
        <h3 class="text-lg font-bold text-[var(--color-primary)]">Progress Pertemuan</h3>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $pertemuanSummary['total'] }} pertemuan</span>
    </div>

    <div class="mt-4 space-y-4">
        @forelse($pertemuanItems as $pertemuan)
            <div class="rounded-2xl border border-slate-200 bg-white p-4">
                <div class="flex flex-col gap-4 border-b border-slate-100 pb-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h4 class="text-base font-bold text-slate-900">Pertemuan {{ $pertemuan->pertemuan_ke }} - {{ $pertemuan->topik }}</h4>
                            <span class="rounded-full bg-indigo-100 px-2.5 py-1 text-[11px] font-semibold text-indigo-700">{{ $pertemuan->jenis_aktivitas }}</span>
                        </div>

                        @if($pertemuan->materi)
                            <p class="mt-2 text-sm text-slate-700">Materi: {{ $pertemuan->materi }}</p>
                        @else
                            <p class="mt-2 text-sm text-slate-500">Materi belum diisi pada pertemuan ini.</p>
                        @endif

                        @if($pertemuan->session)
                            <p class="mt-2 text-xs text-slate-500">Absensi dibuka: {{ optional($pertemuan->session->dibuka_pada)->format('d M Y H:i') ?? '-' }}</p>
                            <p class="text-xs text-slate-500">Absensi ditutup: {{ optional($pertemuan->session->ditutup_pada)->format('d M Y H:i') ?? '-' }}</p>
                            @if($pertemuan->attendance)
                                <p class="mt-1 text-xs text-sky-700">Anda absen pada: {{ optional($pertemuan->attendance->created_at)->format('d M Y H:i') ?? '-' }}</p>
                            @endif
                        @else
                            <p class="mt-2 text-xs text-slate-500">Pertemuan ini tidak membuka sesi absensi.</p>
                        @endif
                    </div>

                    <div class="w-full min-w-[12rem] space-y-2 lg:w-auto lg:text-right">
                        @if($pertemuan->attendance_status === 'tanpa_absensi')
                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Tanpa Absensi</span>
                        @else
                            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                {{ $pertemuan->attendance_status === 'berlangsung' ? 'bg-emerald-100 text-emerald-700' : ($pertemuan->attendance_status === 'terjadwal' ? 'bg-amber-100 text-amber-700' : ($pertemuan->attendance_status === 'tercatat' ? 'bg-sky-100 text-sky-700' : ($pertemuan->attendance_status === 'libur' ? 'bg-rose-100 text-rose-700' : 'bg-rose-100 text-rose-700'))) }}">
                                {{ $pertemuan->attendance_status === 'berlangsung' ? 'Sedang Berlangsung' : ($pertemuan->attendance_status === 'terjadwal' ? 'Terjadwal' : ($pertemuan->attendance_status === 'tercatat' ? 'Sudah Absen' : ($pertemuan->attendance_status === 'libur' ? 'Hari Libur' : 'Terlewat'))) }}
                            </span>

                            @if($pertemuan->session?->bisa_absen)
                                <form method="POST" action="{{ route('siswa.absensi.store', $pertemuan->session) }}">
                                    @csrf
                                    <button class="btn-brand mt-2 w-full rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white lg:w-auto">Absen Sekarang</button>
                                </form>
                            @elseif($pertemuan->attendance_status === 'libur')
                                <p class="text-xs text-rose-700">Absensi ditutup karena hari libur {{ $pertemuan->session?->holiday_info?->nama ? ': '.$pertemuan->session->holiday_info->nama : '' }}.</p>
                            @endif
                        @endif
                    </div>
                </div>

                <div class="mt-4">
                    <div class="mb-3 flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-800">Tugas Pertemuan</p>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700">{{ $pertemuan->tasks->count() }} tugas</span>
                    </div>

                    @forelse($pertemuan->tasks as $task)
                        <div class="mb-3 rounded-xl border border-slate-200 bg-slate-50 p-3 last:mb-0">
                            <div class="flex flex-col gap-3 lg:flex-row lg:items-start lg:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $task->judul_tampil ?? $task->judul }}</p>
                                    <p class="mt-1 text-sm text-slate-600">{{ $task->deskripsi_tampil ?? $task->deskripsi }}</p>
                                    <p class="mt-2 text-xs text-slate-500">Deadline: {{ \Illuminate\Support\Carbon::parse($task->deadline)->format('d M Y H:i') }}</p>
                                    @if($task->submitted_at_siswa)
                                        <p class="mt-1 text-xs text-sky-700">Dikumpulkan: {{ \Illuminate\Support\Carbon::parse($task->submitted_at_siswa)->format('d M Y H:i') }}</p>
                                    @endif
                                </div>

                                <div class="text-sm lg:text-right">
                                    @if($task->status_pengumpulan_siswa)
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $task->status_pengumpulan_siswa === 'tepat_waktu' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                            {{ ucfirst(str_replace('_', ' ', $task->status_pengumpulan_siswa)) }}
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-200 px-3 py-1 text-xs font-semibold text-slate-600">Belum Dikumpulkan</span>
                                    @endif
                                    <p class="mt-2 text-xs text-slate-600">Nilai: {{ $task->nilai_siswa !== null ? number_format($task->nilai_siswa, 2) : '-' }}</p>
                                </div>
                            </div>

                            <form method="POST" action="{{ route('siswa.tugas.submit', $task->id) }}" enctype="multipart/form-data" class="mt-3 grid gap-3 md:grid-cols-[1fr_auto] md:items-center">
                                @csrf
                                <input type="file" name="file_tugas" class="w-full rounded-lg border-slate-300 text-sm" required>
                                <button class="btn-brand rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white md:min-w-[9.5rem]">Upload Tugas</button>
                            </form>
                        </div>
                    @empty
                        <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-center text-sm text-slate-500">Tidak ada tugas pada pertemuan ini.</p>
                    @endforelse
                </div>
            </div>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">Belum ada data pertemuan untuk mata pelajaran ini.</p>
        @endforelse
    </div>
</div>
@endsection
