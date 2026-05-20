@extends('layouts.dashboard')
@section('title', 'Nilai Wali Kelas')
@section('heading', 'Nilai Wali Kelas')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
@php($isStudentDetail = $isStudentDetail ?? false)

<div class="surface-card p-5">
    <h2 class="text-lg font-bold text-[var(--color-primary)]">Penginputan Nilai Wali Kelas</h2>
    <p class="mt-1 text-sm text-slate-600">Alur: pilih siswa di kelas wali -> buka detail siswa -> input nilai setiap mata pelajaran (Tugas 1-4, UTS, UAS).</p>
</div>

@if(! $isStudentDetail)
    <div class="surface-card mt-6 p-5">
        @if($kelasWali->isEmpty())
            <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-700">Anda belum terdaftar sebagai wali kelas.</p>
        @else
            <form method="GET" class="grid gap-3 md:grid-cols-3">
                <label class="text-sm md:col-span-1">
                    <span class="mb-1 block text-slate-600">Kelas Wali</span>
                    <select name="kelas_id" class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach($kelasWali as $kelas)
                            <option value="{{ $kelas->id }}" @selected($selectedClass && $selectedClass->id === $kelas->id)>
                                {{ $kelas->kelas_label }} | {{ ucfirst($kelas->semester) }} {{ $kelas->tahun_ajaran }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm md:col-span-1">
                    <span class="mb-1 block text-slate-600">Cari Siswa</span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $q ?? '' }}"
                        placeholder="Cari nama / NIS"
                        class="w-full rounded-xl border-slate-300 text-sm"
                    >
                </label>
                <div class="flex items-end gap-2 md:col-span-1">
                    <button type="submit" class="btn-brand rounded-xl bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Terapkan</button>
                    <a href="{{ route('guru.wali-kelas.nilai.index') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Reset</a>
                </div>
            </form>

            @if($selectedClass)
                <div class="mt-4 rounded-xl bg-slate-50 p-4 text-sm text-slate-700">
                    <p>Kelas: <span class="font-semibold">{{ $selectedClass->kelas_label }}</span></p>
                    <p class="mt-1">Semester: <span class="font-semibold">{{ ucfirst($selectedClass->semester) }}</span> | Tahun Ajaran: <span class="font-semibold">{{ $selectedClass->tahun_ajaran }}</span></p>
                </div>
            @endif

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-slate-500">
                            <th class="pb-3">NIS</th>
                            <th class="pb-3">Nama Siswa</th>
                            <th class="pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students ?? [] as $student)
                            <tr class="border-t border-slate-200">
                                <td class="py-3 text-slate-700">{{ $student->nis }}</td>
                                <td class="py-3 text-slate-900">{{ $student->nama_siswa }}</td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('guru.wali-kelas.nilai.show', $student->student_id) }}" class="inline-flex rounded-lg bg-[var(--color-primary)] px-3 py-1.5 text-xs font-semibold text-white">
                                        Detail Nilai Siswa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-slate-500">
                                    {{ ($q ?? '') !== '' ? 'Siswa tidak ditemukan.' : 'Belum ada data siswa pada kelas ini.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($students)
                <div class="mt-4">{{ $students->links() }}</div>
            @endif
        @endif
    </div>
@else
    <div class="surface-card mt-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Detail Nilai Siswa</p>
                <h3 class="mt-1 text-2xl font-extrabold text-[var(--color-primary)]">{{ $selectedStudent->user?->name ?? '-' }}</h3>
                <p class="text-sm font-medium text-slate-600 mt-1">NIS: {{ $selectedStudent->nis ?? '-' }}</p>
                
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 border-t border-slate-100 pt-3">
                    <div>
                        <span class="font-semibold text-slate-700">Kelas Wali:</span> {{ $selectedClass->kelas_label }}
                    </div>
                    <div class="h-3 w-px bg-slate-200"></div>
                    <div>
                        <span class="font-semibold text-slate-700">Semester:</span> {{ ucfirst($selectedClass->semester) }}
                    </div>
                    <div class="h-3 w-px bg-slate-200"></div>
                    <div>
                        <span class="font-semibold text-slate-700">Tahun Ajaran:</span> {{ $selectedClass->tahun_ajaran }}
                    </div>
                </div>
            </div>
            <a href="{{ route('guru.wali-kelas.nilai.index', ['kelas_id' => $selectedClass->id]) }}" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                Kembali ke Daftar Siswa
            </a>
        </div>
    </div>

    <div class="surface-card mt-6 p-5">
        @if($subjects->isEmpty())
            <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-700">Belum ada mata pelajaran pada kelas ini.</p>
        @else
            <form method="GET" class="mb-4">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari mapel/kode/guru" class="w-full max-w-md rounded-xl border-slate-300 text-sm">
            </form>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full min-w-[1020px] text-sm text-left">
                    <thead>
                        <tr class="text-slate-500 border-b border-slate-200">
                            <th class="px-4 pb-3 font-semibold text-slate-600">Mata Pelajaran</th>
                            <th class="px-4 pb-3 font-semibold text-slate-600">Guru Pengampu</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">Tugas 1</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">Tugas 2</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">Tugas 3</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">Tugas 4</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">UTS</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">UAS</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">Nilai Akhir</th>
                            <th class="px-2 pb-3 font-semibold text-center w-24 text-slate-600">Akreditasi</th>
                            <th class="px-4 pb-3 font-semibold text-right w-24 text-slate-600">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse($subjects as $subject)
                            <tr class="hover:bg-slate-50/40 align-middle">
                                <td class="px-4 py-4">
                                    <p class="font-bold text-slate-800">{{ $subject->nama_mapel }}</p>
                                    <p class="text-[11px] font-medium text-slate-400 mt-0.5">{{ $subject->kode_mapel }}</p>
                                </td>
                                <td class="px-4 py-4 text-slate-600 font-medium">{{ $subject->nama_guru }}</td>
                                @php($formId = 'nilai-form-'.$subject->teacher_subject_class_id.'-'.$selectedStudent->id)
                                <td class="px-2 py-4 text-center">
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="tugas_1" value="{{ $subject->tugas_1 }}" class="w-16 rounded-xl border-slate-200 text-center text-xs focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] shadow-sm" required>
                                </td>
                                <td class="px-2 py-4 text-center">
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="tugas_2" value="{{ $subject->tugas_2 }}" class="w-16 rounded-xl border-slate-200 text-center text-xs focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] shadow-sm" required>
                                </td>
                                <td class="px-2 py-4 text-center">
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="tugas_3" value="{{ $subject->tugas_3 }}" class="w-16 rounded-xl border-slate-200 text-center text-xs focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] shadow-sm" required>
                                </td>
                                <td class="px-2 py-4 text-center">
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="tugas_4" value="{{ $subject->tugas_4 }}" class="w-16 rounded-xl border-slate-200 text-center text-xs focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] shadow-sm" required>
                                </td>
                                <td class="px-2 py-4 text-center">
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="uts" value="{{ $subject->uts }}" class="w-16 rounded-xl border-slate-200 text-center text-xs focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] shadow-sm" required>
                                </td>
                                <td class="px-2 py-4 text-center">
                                    <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="uas" value="{{ $subject->uas }}" class="w-16 rounded-xl border-slate-200 text-center text-xs focus:border-[var(--color-primary)] focus:ring-[var(--color-primary)] shadow-sm" required>
                                </td>
                                <td class="px-2 py-4 text-center font-bold text-slate-800">
                                    {{ $subject->nilai_akhir !== null ? number_format($subject->nilai_akhir, 2) : '-' }}
                                </td>
                                <td class="px-2 py-4 text-center">
                                    @if($subject->akreditasi)
                                        <span class="inline-flex rounded-lg px-2.5 py-0.5 text-xs font-bold {{ $subject->nilai_akhir >= 75 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                                            {{ $subject->akreditasi }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 font-medium">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <form id="{{ $formId }}" method="POST" action="{{ route('guru.wali-kelas.nilai.store') }}" class="inline">
                                        @csrf
                                        <input type="hidden" name="teacher_subject_class_id" value="{{ $subject->teacher_subject_class_id }}">
                                        <input type="hidden" name="student_id" value="{{ $selectedStudent->id }}">
                                        <button class="rounded-xl bg-[var(--color-primary)] hover:bg-[var(--color-primary)]/90 px-4 py-2 text-xs font-bold text-white shadow-sm transition">
                                            Simpan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="px-4 py-8 text-center text-slate-400 font-medium">
                                    {{ $q !== '' ? 'Mata pelajaran tidak ditemukan.' : 'Belum ada data mata pelajaran pada kelas ini.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $subjects->links() }}</div>
        @endif
    </div>
@endif
@endsection
