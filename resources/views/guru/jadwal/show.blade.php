@extends('layouts.dashboard')
@section('title', 'Detail Kelas')
@section('heading', 'Detail Kelas')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 xl:grid-cols-3">
    <div class="surface-card p-5 xl:col-span-2">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Informasi Kelas</p>
        <h2 class="mt-2 text-xl font-bold text-[var(--color-primary)]">{{ $item->subject?->nama ?? '-' }}</h2>
        <p class="mt-1 text-sm text-slate-600">Kode: {{ $item->subject?->kode ?? '-' }} | Kelas: {{ $item->kelas_label ?? ($item->schoolClass?->nama ?? '-') }}</p>
        <p class="mt-1 text-sm text-slate-600">Semester: {{ ucfirst($item->semester) }} | Tahun Ajaran: {{ $item->tahun_ajaran }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Ringkasan</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $classStudents->count() }}</p>
        <p class="mt-1 text-sm text-slate-600">Jumlah siswa dalam kelas</p>
        <p class="mt-4 text-sm text-slate-600">Total tugas: <span id="total-tugas-counter" class="font-semibold text-slate-900">{{ $tasks->total() }}</span></p>
        <p class="mt-1 text-sm text-slate-600">Total sesi absensi: <span class="font-semibold text-slate-900">{{ $attendanceSessions->count() }}</span></p>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h3 class="text-lg font-bold text-[var(--color-primary)]">Jadwal Kelas</h3>
    <div class="mt-4 grid gap-3 md:grid-cols-2">
        @forelse($item->schedules as $schedule)
            <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <p class="text-sm font-semibold text-slate-900">{{ $labelHari[$schedule->hari_ke] ?? '-' }}</p>
                <p class="mt-1 text-sm text-slate-600">{{ substr($schedule->jam_mulai, 0, 5) }} - {{ substr($schedule->jam_selesai, 0, 5) }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $schedule->ruangan ?: '-' }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada jadwal untuk kelas mapel ini.</p>
        @endforelse
    </div>
</div>

<div class="grid gap-6 mt-6 xl:grid-cols-2">
    <div class="surface-card p-5">
        <h3 class="font-semibold text-[var(--color-primary)]">Buka Sesi Absensi</h3>
        <p class="mt-1 text-sm text-slate-600">Atur jadwal absensi dari halaman detail ini. Siswa akan melihat sesi sesuai jadwal buka.</p>
        <form method="POST" action="{{ route('guru.absensi.open') }}" class="mt-4 space-y-3" data-confirm-absensi>
            @csrf
            <input type="hidden" name="teacher_subject_class_id" value="{{ $item->id }}">
            <label class="block text-sm">
                <span class="mb-1 block font-semibold text-slate-700">Jadwal Buka Absensi</span>
                <div class="flex gap-2">
                    <input
                        id="jadwal_buka_baru"
                        type="datetime-local"
                        name="dibuka_pada"
                        value="{{ old('dibuka_pada', $defaultOpenTime) }}"
                        class="w-full rounded-lg border-slate-300 text-sm"
                        required
                    >
                    <button type="button" data-set-now-target="jadwal_buka_baru" class="rounded-lg border border-slate-300 px-3 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Set Sekarang
                    </button>
                </div>
            </label>
            <label class="block text-sm">
                <span class="mb-1 block font-semibold text-slate-700">Durasi (menit)</span>
                <input
                    type="number"
                    name="durasi_menit"
                    min="5"
                    max="240"
                    value="{{ old('durasi_menit', 30) }}"
                    class="w-full rounded-lg border-slate-300 text-sm"
                    required
                >
            </label>
            <label class="block text-sm">
                <span class="mb-1 block font-semibold text-slate-700">Topik Pertemuan</span>
                <input
                    type="text"
                    name="topik_pertemuan"
                    value="{{ old('topik_pertemuan') }}"
                    placeholder="Contoh: Struktur Data Dasar"
                    class="w-full rounded-lg border-slate-300 text-sm"
                >
            </label>
            <label class="block text-sm">
                <span class="mb-1 block font-semibold text-slate-700">Materi Pertemuan (opsional)</span>
                <textarea
                    name="materi_pertemuan"
                    rows="3"
                    placeholder="Ringkasan materi yang diberikan di pertemuan ini"
                    class="w-full rounded-lg border-slate-300 text-sm"
                >{{ old('materi_pertemuan') }}</textarea>
            </label>
            <div class="flex items-center gap-2">
                <button class="btn-brand rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Jadwalkan Absensi</button>
            </div>
        </form>
    </div>

    <div class="surface-card p-5">
        <div class="flex items-center justify-between">
            <h3 class="font-semibold text-[var(--color-primary)]">Riwayat Sesi Absensi</h3>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $attendanceSessions->count() }} sesi</span>
        </div>
        <div class="mt-4 space-y-3 max-h-[25rem] overflow-y-auto pr-1">
            @forelse($attendanceSessions as $session)
                <div class="rounded-xl border border-slate-200 p-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="font-semibold text-slate-900">Pertemuan {{ $session->pertemuan_ke }}</p>
                            <p class="text-xs text-slate-600">{{ $session->meeting?->topik ?? 'Topik belum diisi' }}</p>
                            <p class="text-xs text-slate-500">Dibuka: {{ optional($session->dibuka_pada)->format('d M Y H:i') ?? '-' }}</p>
                            <p class="text-xs text-slate-500">Ditutup: {{ optional($session->ditutup_pada)->format('d M Y H:i') ?? '-' }}</p>
                            @if($session->meeting?->catatan)
                                <p class="mt-1 text-xs text-slate-500">Materi: {{ $session->meeting->catatan }}</p>
                            @endif
                        </div>
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold
                            {{ $session->status_label === 'berlangsung' ? 'bg-emerald-100 text-emerald-700' : ($session->status_label === 'terjadwal' ? 'bg-amber-100 text-amber-700' : ($session->status_label === 'libur' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-700')) }}">
                            {{ $session->status_label === 'berlangsung' ? 'Berlangsung' : ($session->status_label === 'terjadwal' ? 'Terjadwal' : ($session->status_label === 'libur' ? 'Hari Libur' : 'Ditutup')) }}
                        </span>
                    </div>
                    @if($session->holiday_info)
                        <p class="mt-2 rounded-lg bg-rose-50 px-2 py-1 text-xs text-rose-700">
                            Hari libur: {{ $session->holiday_info->nama }}
                        </p>
                    @endif
                    <p class="mt-2 text-xs text-slate-600">Siswa tercatat: {{ $session->attendances_count }}</p>
                    <div class="mt-2 flex flex-wrap items-center gap-2">
                        <a href="{{ route('guru.jadwal.show', ['teacherSubjectClass' => $item->id, 'sesi_absen' => $session->id]) }}" class="inline-flex rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700">
                            Lihat Detail Sesi
                        </a>
                        <form method="POST" action="{{ route('guru.absensi.destroy', $session) }}" data-confirm-delete-absensi>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">
                                Hapus Sesi
                            </button>
                        </form>
                        <details class="w-full">
                            <summary class="inline-flex cursor-pointer rounded-lg border border-[var(--color-primary)] px-3 py-1.5 text-xs font-semibold text-[var(--color-primary)]">
                                Edit Jadwal
                            </summary>
                            <form method="POST" action="{{ route('guru.absensi.update', $session) }}" class="mt-3 grid gap-2 rounded-xl border border-slate-200 bg-slate-50 p-3 text-xs" data-confirm-edit-absensi>
                                @csrf
                                @method('PATCH')
                                <label class="block">
                                    <span class="mb-1 block font-semibold text-slate-700">Jadwal Buka</span>
                                    <div class="flex gap-2">
                                        <input
                                            id="edit_jadwal_{{ $session->id }}"
                                            type="datetime-local"
                                            name="dibuka_pada"
                                            value="{{ optional($session->dibuka_pada)->format('Y-m-d\\TH:i') }}"
                                            class="w-full rounded-lg border-slate-300 text-xs"
                                            required
                                        >
                                        <button type="button" data-set-now-target="edit_jadwal_{{ $session->id }}" class="rounded-lg border border-slate-300 px-3 font-semibold text-slate-700 hover:bg-white">
                                            Set Sekarang
                                        </button>
                                    </div>
                                </label>
                                <label class="block">
                                    <span class="mb-1 block font-semibold text-slate-700">Durasi (menit)</span>
                                    <input
                                        type="number"
                                        name="durasi_menit"
                                        min="5"
                                        max="240"
                                        value="{{ old('durasi_menit', $session->durasi_menit) }}"
                                        class="w-full rounded-lg border-slate-300 text-xs"
                                        required
                                    >
                                </label>
                                <label class="block">
                                    <span class="mb-1 block font-semibold text-slate-700">Topik Pertemuan</span>
                                    <input
                                        type="text"
                                        name="topik_pertemuan"
                                        value="{{ old('topik_pertemuan', $session->meeting?->topik) }}"
                                        class="w-full rounded-lg border-slate-300 text-xs"
                                    >
                                </label>
                                <label class="block">
                                    <span class="mb-1 block font-semibold text-slate-700">Materi Pertemuan</span>
                                    <textarea
                                        name="materi_pertemuan"
                                        rows="3"
                                        class="w-full rounded-lg border-slate-300 text-xs"
                                    >{{ old('materi_pertemuan', $session->meeting?->catatan) }}</textarea>
                                </label>
                                <button class="w-fit rounded-lg bg-[var(--color-primary)] px-3 py-1.5 font-semibold text-white">
                                    Simpan Perubahan Jadwal
                                </button>
                            </form>
                        </details>
                    </div>
                </div>
            @empty
                <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center text-sm text-slate-500">Belum ada sesi absensi untuk kelas ini.</p>
            @endforelse
        </div>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <div class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        <div>
            <h3 class="font-semibold text-[var(--color-primary)]">Daftar Siswa & Status Absensi</h3>
            <p class="mt-1 text-sm text-slate-600">Nama siswa, NIS, dan status absensi per sesi ditampilkan di sini.</p>
        </div>
        <form method="GET" class="w-full max-w-md">
            <label class="text-sm">
                <span class="mb-1 block text-slate-600">Pilih Sesi Absensi</span>
                <select name="sesi_absen" onchange="this.form.submit()" class="w-full rounded-xl border-slate-300 text-sm focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)]">
                    <option value="">Pilih pertemuan</option>
                    @foreach($attendanceSessions as $sessionOption)
                        <option value="{{ $sessionOption->id }}" @selected($selectedSession && $selectedSession->id === $sessionOption->id)>
                            Pertemuan {{ $sessionOption->pertemuan_ke }} | {{ optional($sessionOption->dibuka_pada)->format('d M Y H:i') }}
                        </option>
                    @endforeach
                </select>
            </label>
        </form>
    </div>

    @if($selectedSession)
        <div class="mt-4 grid gap-3 rounded-xl bg-slate-50 p-4 md:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-lg bg-white p-3 text-sm">
                <p class="text-slate-500">Pertemuan</p>
                <p class="font-semibold text-slate-900">{{ $selectedSession->pertemuan_ke }}</p>
            </div>
            <div class="rounded-lg bg-white p-3 text-sm">
                <p class="text-slate-500">Dibuka</p>
                <p class="font-semibold text-slate-900">{{ optional($selectedSession->dibuka_pada)->format('d M Y H:i') ?? '-' }}</p>
            </div>
            <div class="rounded-lg bg-white p-3 text-sm">
                <p class="text-slate-500">Hadir</p>
                <p id="rekap-hadir" class="font-semibold text-emerald-700">{{ $rekapAbsensi['hadir'] }}</p>
            </div>
            <div class="rounded-lg bg-white p-3 text-sm">
                <p class="text-slate-500">Izin/Sakit</p>
                <p id="rekap-izin-sakit" class="font-semibold text-amber-700">{{ $rekapAbsensi['izin'] + $rekapAbsensi['sakit'] }}</p>
            </div>
            <div class="rounded-lg bg-white p-3 text-sm">
                <p class="text-slate-500">Belum/Alfa</p>
                <p id="rekap-belum-alfa" class="font-semibold text-rose-700">{{ $rekapAbsensi['belum'] + $rekapAbsensi['alfa'] }}</p>
            </div>
        </div>
        @if($selectedSession->status_label === 'libur')
            <p class="mt-3 rounded-lg bg-rose-50 px-3 py-2 text-sm text-rose-700">
                Sesi ini jatuh pada hari libur {{ $selectedSession->holiday_info?->nama ? ': '.$selectedSession->holiday_info->nama : '' }}. Rekap absensi tidak dihitung.
            </p>
        @endif
    @endif

    <div class="mt-5 overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="pb-3">NIS</th>
                    <th class="pb-3">Nama Siswa</th>
                    <th class="pb-3">Status</th>
                    <th class="pb-3">Waktu Absen</th>
                    <th class="pb-3">Input Absensi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classStudents as $student)
                    <tr class="border-t border-slate-200 align-top">
                        <td class="py-3 text-slate-700">{{ $student->nis }}</td>
                        <td class="py-3 text-slate-900">{{ $student->nama_siswa }}</td>
                        <td class="py-3" data-attendance-status-cell="{{ $student->student_id }}">
                            @if($selectedSession && $selectedSession->status_label === 'libur')
                                <span class="rounded-full bg-rose-100 px-2.5 py-1 text-[11px] font-semibold text-rose-700">LIBUR</span>
                            @elseif($student->attendance_status)
                                <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold
                                    {{ $student->attendance_status === 'hadir' ? 'bg-emerald-100 text-emerald-700' : ($student->attendance_status === 'alfa' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                    {{ strtoupper($student->attendance_status) }}
                                </span>
                                @if($student->attendance_keterangan)
                                    <p class="mt-1 text-xs text-slate-500">{{ $student->attendance_keterangan }}</p>
                                @endif
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">BELUM ABSEN</span>
                            @endif
                        </td>
                        <td class="py-3 text-xs text-slate-600" data-attendance-time-cell="{{ $student->student_id }}">
                            {{ $student->attendance_recorded_at ? \Illuminate\Support\Carbon::parse($student->attendance_recorded_at)->format('d M Y H:i') : '-' }}
                        </td>
                        <td class="py-3">
                            @if($selectedSession && $selectedSession->status_label === 'libur')
                                <span class="text-xs text-rose-700">
                                    Hari libur {{ $selectedSession->holiday_info?->nama ? ': '.$selectedSession->holiday_info->nama : '' }}. Input absensi ditutup.
                                </span>
                            @elseif($selectedSession)
                                <form method="POST" action="{{ route('guru.absensi.manual.store') }}" class="grid gap-2 lg:grid-cols-3 js-attendance-form" data-student-id="{{ $student->student_id }}">
                                    @csrf
                                    <input type="hidden" name="attendance_session_id" value="{{ $selectedSession->id }}">
                                    <input type="hidden" name="student_id" value="{{ $student->student_id }}">
                                    <select name="status" class="rounded-lg border-slate-300 text-xs">
                                        <option value="hadir" @selected($student->attendance_status === 'hadir')>Hadir</option>
                                        <option value="izin" @selected($student->attendance_status === 'izin')>Izin</option>
                                        <option value="sakit" @selected($student->attendance_status === 'sakit')>Sakit</option>
                                        <option value="alfa" @selected($student->attendance_status === 'alfa')>Alfa</option>
                                    </select>
                                    <input type="text" name="keterangan" value="{{ $student->attendance_keterangan }}" placeholder="Keterangan" class="rounded-lg border-slate-300 text-xs">
                                    <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white">Simpan</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-500">Pilih sesi absensi terlebih dahulu.</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 text-center text-slate-500">Data siswa belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="grid gap-6 mt-6 xl:grid-cols-2">
    <div class="surface-card p-5">
        <h3 class="font-semibold text-[var(--color-primary)]">Tambah Tugas</h3>
        <form id="ajax-task-form" method="POST" action="{{ route('guru.jadwal.tugas.store', $item) }}" class="mt-4 space-y-3">
            @csrf
            <select name="meeting_id" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">Tanpa Pertemuan (Tugas Saja)</option>
                @foreach($meetingOptions as $meetingOption)
                    <option value="{{ $meetingOption->id }}" @selected((int) old('meeting_id') === (int) $meetingOption->id)>
                        Pertemuan {{ $meetingOption->pertemuan_ke }} - {{ $meetingOption->topik }}
                    </option>
                @endforeach
            </select>
            <input name="judul" placeholder="Judul tugas" class="w-full rounded-lg border-slate-300 text-sm" required>
            <textarea name="deskripsi" placeholder="Deskripsi tugas" class="w-full rounded-lg border-slate-300 text-sm" rows="4" required></textarea>
            <input type="datetime-local" name="deadline" class="w-full rounded-lg border-slate-300 text-sm" required>
            <button type="submit" class="btn-brand rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Simpan Tugas</button>
        </form>
    </div>

    <div class="surface-card p-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <h3 class="font-semibold text-[var(--color-primary)]">Nilai Akhir Siswa</h3>
            <form method="GET" class="w-full sm:max-w-xs">
                @if($selectedSession)
                    <input type="hidden" name="sesi_absen" value="{{ $selectedSession->id }}">
                @endif
                <input
                    type="text"
                    name="q_nilai"
                    value="{{ $qNilai ?? '' }}"
                    placeholder="Cari NIS / Nama siswa"
                    class="w-full rounded-lg border-slate-300 text-sm"
                >
            </form>
        </div>
        <div class="mt-4 max-h-96 overflow-y-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500">
                        <th class="pb-2">NIS</th>
                        <th class="pb-2">Nama</th>
                        <th class="pb-2">Nilai</th>
                        <th class="pb-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($nilaiStudents as $student)
                        <tr class="border-t border-slate-200">
                            <td class="py-2 text-xs text-slate-700">{{ $student->nis }}</td>
                            <td class="py-2 text-slate-800">{{ $student->nama_siswa }}</td>
                            <td class="py-2 text-slate-700">
                                <span data-nilai-cell="{{ $student->student_id }}">
                                    {{ $student->nilai_akhir !== null ? number_format($student->nilai_akhir, 2) . ' (' . $student->akreditasi . ')' : '-' }}
                                </span>
                            </td>
                            <td class="py-2">
                                <form method="POST" action="{{ route('guru.jadwal.nilai-akhir.store', $item) }}" class="flex gap-2 js-final-grade-form" data-student-id="{{ $student->student_id }}">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $student->student_id }}">
                                    <input type="number" step="0.01" min="0" max="100" name="nilai_akhir" value="{{ $student->nilai_akhir !== null ? number_format((float) $student->nilai_akhir, 2, '.', '') : '' }}" class="w-24 rounded-lg border-slate-300 text-xs" placeholder="0-100" required>
                                    <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-slate-500">
                                {{ !empty($qNilai) ? 'Siswa tidak ditemukan untuk pencarian tersebut.' : 'Data siswa belum tersedia.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h3 class="font-semibold text-[var(--color-primary)]">Daftar Tugas</h3>
    <div id="task-list-container" class="mt-4 space-y-3">
        @forelse($tasks as $task)
            <div class="rounded-xl border border-slate-200 px-4 py-3" data-task-item-id="{{ $task->id }}">
                <p class="font-semibold text-slate-900">{{ $task->judul }}</p>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $task->meeting ? 'Pertemuan '.$task->meeting->pertemuan_ke.' - '.$task->meeting->topik : 'Belum ditautkan ke pertemuan' }}
                </p>
                <p class="mt-1 text-sm text-slate-600">{{ $task->deskripsi }}</p>
                <p class="mt-2 text-xs text-slate-500">Deadline: {{ \Illuminate\Support\Carbon::parse($task->deadline)->format('d M Y H:i') }}</p>
            </div>
        @empty
            <p id="task-empty-state" class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500">Belum ada tugas pada kelas mapel ini.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $tasks->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
    function toLocalDateTimeValue(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');
        return `${year}-${month}-${day}T${hours}:${minutes}`;
    }

    document.querySelectorAll('button[data-set-now-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            const inputId = button.getAttribute('data-set-now-target');
            const target = document.getElementById(inputId);
            if (!target) return;
            target.value = toLocalDateTimeValue(new Date());
            target.dispatchEvent(new Event('input', { bubbles: true }));
            target.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    document.querySelectorAll('form[data-confirm-absensi]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            Swal.fire({
                title: 'Jadwalkan sesi absensi?',
                text: 'Pastikan waktu buka dan durasi sudah benar.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, jadwalkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#1E3A5F'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll('form[data-confirm-edit-absensi]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            Swal.fire({
                title: 'Simpan perubahan jadwal absensi?',
                text: 'Perubahan waktu akan langsung berlaku ke siswa.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, simpan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#1E3A5F'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    document.querySelectorAll('form[data-confirm-delete-absensi]').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            Swal.fire({
                title: 'Hapus sesi absensi ini?',
                text: 'Data absensi pada sesi ini akan ikut terhapus.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#b91c1c'
            }).then(function (result) {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

    function extractErrorMessage(payload, fallback) {
        if (payload && payload.message) {
            return payload.message;
        }

        if (payload && payload.errors) {
            const firstField = Object.keys(payload.errors)[0];
            if (firstField && Array.isArray(payload.errors[firstField]) && payload.errors[firstField].length > 0) {
                return payload.errors[firstField][0];
            }
        }

        return fallback;
    }

    function attendanceBadge(status, keterangan) {
        const statusText = String(status || '').toUpperCase();
        let badgeClass = 'bg-amber-100 text-amber-700';

        if (status === 'hadir') {
            badgeClass = 'bg-emerald-100 text-emerald-700';
        } else if (status === 'alfa') {
            badgeClass = 'bg-rose-100 text-rose-700';
        }

        const note = keterangan ? `<p class="mt-1 text-xs text-slate-500">${keterangan}</p>` : '';
        return `<span class="rounded-full px-2.5 py-1 text-[11px] font-semibold ${badgeClass}">${statusText}</span>${note}`;
    }

    function showToast(icon, title) {
        Swal.fire({
            icon: icon,
            title: title,
            timer: 1500,
            showConfirmButton: false
        });
    }

    document.querySelectorAll('.js-attendance-form').forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const submitButton = form.querySelector('button[type="submit"]');
            const previousLabel = submitButton ? submitButton.textContent : '';

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Menyimpan...';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: new FormData(form),
                    credentials: 'same-origin'
                });

                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(extractErrorMessage(payload, 'Gagal menyimpan absensi.'));
                }

                const studentId = form.getAttribute('data-student-id');
                const statusCell = document.querySelector(`[data-attendance-status-cell="${studentId}"]`);
                const timeCell = document.querySelector(`[data-attendance-time-cell="${studentId}"]`);

                if (statusCell) {
                    statusCell.innerHTML = attendanceBadge(payload.attendance.status, payload.attendance.keterangan);
                }

                if (timeCell) {
                    timeCell.textContent = payload.attendance.recorded_at || '-';
                }

                const rekapHadir = document.getElementById('rekap-hadir');
                const rekapIzinSakit = document.getElementById('rekap-izin-sakit');
                const rekapBelumAlfa = document.getElementById('rekap-belum-alfa');

                if (rekapHadir && payload.rekap) {
                    rekapHadir.textContent = payload.rekap.hadir;
                }

                if (rekapIzinSakit && payload.rekap) {
                    rekapIzinSakit.textContent = payload.rekap.izin_sakit;
                }

                if (rekapBelumAlfa && payload.rekap) {
                    rekapBelumAlfa.textContent = payload.rekap.belum_alfa;
                }

                showToast('success', payload.message || 'Absensi berhasil disimpan.');
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: error.message || 'Terjadi kesalahan saat menyimpan absensi.'
                });
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = previousLabel || 'Simpan';
                }
            }
        });
    });

    function escapeHtml(value) {
        return String(value ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }

    const taskForm = document.getElementById('ajax-task-form');
    if (taskForm) {
        taskForm.addEventListener('submit', async function (event) {
            event.preventDefault();

            const submitButton = taskForm.querySelector('button[type="submit"]');
            const previousLabel = submitButton ? submitButton.textContent : '';

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Menyimpan...';
            }

            try {
                const response = await fetch(taskForm.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: new FormData(taskForm),
                    credentials: 'same-origin'
                });

                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(extractErrorMessage(payload, 'Gagal menambahkan tugas.'));
                }

                const container = document.getElementById('task-list-container');
                const emptyState = document.getElementById('task-empty-state');
                const totalCounter = document.getElementById('total-tugas-counter');

                if (emptyState) {
                    emptyState.remove();
                }

                if (container && payload.task) {
                    const taskHtml = `
                        <div class="rounded-xl border border-slate-200 px-4 py-3" data-task-item-id="${payload.task.id}">
                            <p class="font-semibold text-slate-900">${escapeHtml(payload.task.judul)}</p>
                            <p class="mt-1 text-xs text-slate-500">${escapeHtml(payload.task.meeting_label)}</p>
                            <p class="mt-1 text-sm text-slate-600">${escapeHtml(payload.task.deskripsi)}</p>
                            <p class="mt-2 text-xs text-slate-500">Deadline: ${escapeHtml(payload.task.deadline_label)}</p>
                        </div>
                    `;
                    container.insertAdjacentHTML('afterbegin', taskHtml);
                }

                if (totalCounter && typeof payload.total_tugas !== 'undefined') {
                    totalCounter.textContent = payload.total_tugas;
                }

                taskForm.reset();
                showToast('success', payload.message || 'Tugas berhasil ditambahkan.');
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: error.message || 'Terjadi kesalahan saat menambah tugas.'
                });
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = previousLabel || 'Simpan Tugas';
                }
            }
        });
    }

    document.querySelectorAll('.js-final-grade-form').forEach(function (form) {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            const submitButton = form.querySelector('button[type="submit"]');
            const previousLabel = submitButton ? submitButton.textContent : '';

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.textContent = 'Menyimpan...';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json' },
                    body: new FormData(form),
                    credentials: 'same-origin'
                });

                const payload = await response.json();

                if (!response.ok) {
                    throw new Error(extractErrorMessage(payload, 'Gagal menyimpan nilai akhir.'));
                }

                const studentId = form.getAttribute('data-student-id');
                const nilaiCell = document.querySelector(`[data-nilai-cell="${studentId}"]`);

                if (nilaiCell && payload.nilai && payload.nilai.label) {
                    nilaiCell.textContent = payload.nilai.label;
                }

                showToast('success', payload.message || 'Nilai akhir berhasil disimpan.');
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: error.message || 'Terjadi kesalahan saat menyimpan nilai.'
                });
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.textContent = previousLabel || 'Simpan';
                }
            }
        });
    });
</script>
@endpush
