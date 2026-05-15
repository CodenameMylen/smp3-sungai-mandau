@extends('layouts.dashboard')
@section('title', 'Absensi Guru')
@section('heading', 'Absensi')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<div class="surface-card p-5">
    <h3 class="font-semibold text-[var(--color-primary)]">Buka Sesi Absensi Per Kelas</h3>
    <p class="mt-1 text-sm text-slate-600">Guru bisa menjadwalkan jam buka absensi. Siswa hanya dapat menekan tombol absen saat sesi berlangsung.</p>
    <div class="mt-4 grid gap-4 md:grid-cols-2">
        @forelse($kelasMapel as $item)
            <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h4 class="font-semibold text-slate-900">{{ $item->subject?->nama ?? '-' }}</h4>
                        <p class="text-sm text-slate-600">{{ $item->schoolClass?->nama ?? '-' }}</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Pertemuan {{ $item->pertemuan_berikutnya }}</span>
                </div>
                <div class="mt-3 space-y-1 text-sm text-slate-600">
                    <p>Semester: {{ ucfirst($item->semester) }} | {{ $item->tahun_ajaran }}</p>
                    <p>Jadwal: {{ $item->hari_label }} | {{ $item->jam_label }}</p>
                    <p>Ruangan: {{ $item->ruangan_label }}</p>
                </div>

                <form method="POST" action="{{ route('guru.absensi.open') }}" class="mt-4 space-y-2" data-confirm-open>
                    @csrf
                    <input type="hidden" name="teacher_subject_class_id" value="{{ $item->id }}">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600">
                        Jadwal Buka Absensi
                    </label>
                    <input
                        type="datetime-local"
                        name="dibuka_pada"
                        class="w-full rounded-lg border-slate-300 text-sm"
                        value="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                        required
                    >
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600">
                            Durasi (menit)
                        </label>
                        <input
                            type="number"
                            name="durasi_menit"
                            min="5"
                            max="240"
                            value="15"
                            class="mt-1 w-full rounded-lg border-slate-300 text-sm"
                            required
                        >
                    </div>
                    <button class="btn-brand w-full rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">
                        Jadwalkan
                    </button>
                </form>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500 md:col-span-2">
                Belum ada kelas mapel untuk membuka absensi.
            </p>
        @endforelse
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <h3 class="font-semibold text-[var(--color-primary)]">Riwayat Sesi Absensi</h3>
    <div class="mt-4 grid gap-4 md:grid-cols-2">
        @forelse($sessions as $session)
            <article class="rounded-xl border border-slate-200 bg-white p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h4 class="font-semibold text-slate-900">{{ $session->teacherSubjectClass?->subject?->nama ?? '-' }}</h4>
                        <p class="text-sm text-slate-600">{{ $session->teacherSubjectClass?->schoolClass?->nama ?? '-' }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold
                        {{ $session->status_label === 'berlangsung' ? 'bg-emerald-100 text-emerald-700' : ($session->status_label === 'terjadwal' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-700') }}">
                        {{ $session->status_label === 'berlangsung' ? 'Berlangsung' : ($session->status_label === 'terjadwal' ? 'Terjadwal' : 'Ditutup') }}
                    </span>
                </div>
                <div class="mt-3 space-y-1 text-sm text-slate-600">
                    <p>Pertemuan: {{ $session->pertemuan_ke }}</p>
                    <p>Jadwal: {{ $session->hari_label }} | {{ $session->jam_label }}</p>
                    <p>Ruangan: {{ $session->ruangan_label }}</p>
                    <p>Dibuka: {{ optional($session->dibuka_pada)->format('d M Y H:i') }}</p>
                    <p>Ditutup: {{ optional($session->ditutup_pada)->format('d M Y H:i') ?? '-' }}</p>
                    <p>Kehadiran Masuk: {{ $session->attendances_count }}</p>
                </div>
            </article>
        @empty
            <p class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-500 md:col-span-2">
                Belum ada sesi absensi.
            </p>
        @endforelse
    </div>
    <div class="mt-4">{{ $sessions->links() }}</div>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('form[data-confirm-open]').forEach((form) => {
    form.addEventListener('submit', function (event) {
        event.preventDefault();
        Swal.fire({
            icon: 'question',
            title: 'Jadwalkan Absensi?',
            text: 'Pastikan waktu buka dan durasi sudah sesuai.',
            showCancelButton: true,
            confirmButtonText: 'Ya, Jadwalkan',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});

</script>
@endpush
