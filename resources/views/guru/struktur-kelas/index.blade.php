@extends('layouts.dashboard')
@section('title', 'Struktur Kelas')
@section('heading', 'Struktur Kelas')
@section('sidebar') @include('guru.partials.sidebar') @endsection
@section('content')
<style>
    .class-org-stage {
        overflow-x: auto;
        padding-bottom: 0.5rem;
    }

    .class-org-tree {
        min-width: 940px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.8rem;
    }

    .class-org-node {
        width: 320px;
        border: 1px solid #cbd5e1;
        border-radius: 1rem;
        background: #fff;
        padding: 0.9rem;
        box-shadow: 0 5px 16px rgba(15, 23, 42, 0.05);
    }

    .class-org-node--member {
        width: 280px;
    }

    .class-org-head {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        margin-top: 0.55rem;
    }

    .class-org-avatar {
        width: 2.85rem;
        height: 2.85rem;
        border-radius: 999px;
        background: var(--color-primary);
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #dbeafe;
        flex-shrink: 0;
    }

    .class-org-connector-v {
        width: 2px;
        height: 24px;
        background: #cbd5e1;
        border-radius: 999px;
    }

    .class-org-row-shell {
        width: min(100%, 1120px);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .class-org-row-line {
        width: min(92%, 1060px);
        height: 2px;
        background: #cbd5e1;
        border-radius: 999px;
    }

    .class-org-row {
        margin-top: 0.8rem;
        width: 100%;
        display: grid;
        gap: 0.85rem;
        justify-items: center;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    }

    .class-org-row .class-org-node {
        position: relative;
    }

    .class-org-row .class-org-node::before {
        content: "";
        position: absolute;
        top: -12px;
        left: 50%;
        transform: translateX(-50%);
        width: 2px;
        height: 12px;
        background: #cbd5e1;
        border-radius: 999px;
    }
</style>
@php
    $ketua = $roleHolders['ketua_kelas'] ?? null;
    $pengurusInti = collect([
        ['label' => $roleLabels['wakil_ketua'] ?? 'Wakil Ketua', 'officer' => $roleHolders['wakil_ketua'] ?? null],
        ['label' => $roleLabels['sekretaris'] ?? 'Sekretaris', 'officer' => $roleHolders['sekretaris'] ?? null],
        ['label' => $roleLabels['bendahara'] ?? 'Bendahara', 'officer' => $roleHolders['bendahara'] ?? null],
    ])->filter(fn (array $item): bool => $item['officer'] !== null)->values();

    $totalPosisi = ($ketua ? 1 : 0) + $pengurusInti->count() + $anggota->count();

    $getInitials = function (?string $name): string {
        $clean = trim((string) $name);
        if ($clean === '') {
            return '--';
        }

        $parts = preg_split('/\s+/', $clean) ?: [];
        $parts = array_values(array_filter($parts, fn ($part): bool => $part !== ''));

        if (count($parts) === 1) {
            return mb_strtoupper(mb_substr($parts[0], 0, 2));
        }

        return mb_strtoupper(
            (string) mb_substr($parts[0] ?? '', 0, 1).
            (string) mb_substr($parts[1] ?? '', 0, 1)
        );
    };
@endphp
<div class="space-y-6">
    <section class="surface-card p-5">
        <h2 class="text-lg font-bold text-[var(--color-primary)]">Pengelolaan Struktur Siswa Kelas</h2>
        <p class="mt-1 text-sm text-slate-600">Guru dapat menunjuk dan memberhentikan jabatan kelas: ketua, wakil, sekretaris, bendahara, dan anggota.</p>
    </section>

    @if(!$isWaliKelas)
        <section class="surface-card p-6">
            <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-700">Anda belum terdaftar sebagai wali kelas.</p>
        </section>
    @elseif($classOptions->isEmpty())
        <section class="surface-card p-5">
            <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-amber-700">Anda belum memiliki kelas yang dapat dikelola. Pastikan kelas sudah di-assign ke akun guru.</p>
        </section>
    @else
        <section class="surface-card p-5">
            <form method="GET" class="grid gap-3 md:grid-cols-[1fr_auto]">
                <label class="text-sm">
                    <span class="mb-1 block text-slate-600">Pilih Kelas</span>
                    <select name="kelas_id" class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach($classOptions as $class)
                            <option value="{{ $class->id }}" @selected((int) $selectedClassId === (int) $class->id)>
                                {{ $class->kelas_label }} | {{ ucfirst($class->semester) }} {{ $class->tahun_ajaran }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="mt-auto rounded-xl bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">Tampilkan</button>
            </form>
        </section>

        <section class="surface-card p-5">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3 class="text-lg font-bold text-[var(--color-primary)]">Bagan Struktur Organisasi Kelas</h3>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">{{ $totalPosisi }} posisi</span>
            </div>

            @if($ketua || $pengurusInti->isNotEmpty() || $anggota->isNotEmpty())
                <div class="class-org-stage">
                    <div class="class-org-tree">
                        <article class="class-org-node border-sky-200 bg-sky-50/40">
                            <p class="text-[11px] font-semibold uppercase tracking-[0.15em] text-[var(--color-accent)]">Ketua Kelas</p>
                            @if($ketua)
                                @php($ketuaNama = $ketua->student?->user?->name)
                                <div class="class-org-head">
                                    <div class="class-org-avatar">{{ $getInitials($ketuaNama) }}</div>
                                    <div>
                                        <p class="text-lg font-bold leading-tight text-slate-900">{{ $ketuaNama }}</p>
                                        <p class="mt-1 text-sm text-slate-600">NIS: {{ $ketua->student?->nis ?? '-' }}</p>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('guru.struktur-kelas.dismiss', $ketua) }}" class="mt-3">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Berhentikan</button>
                                </form>
                            @else
                                <p class="mt-3 rounded-lg bg-white px-3 py-2 text-sm text-slate-600">Ketua kelas belum ditunjuk.</p>
                            @endif
                        </article>

                        @if($pengurusInti->isNotEmpty())
                            <div class="class-org-connector-v"></div>
                            <div class="class-org-row-shell">
                                <div class="class-org-row-line"></div>
                                <div class="class-org-row">
                                    @foreach($pengurusInti as $item)
                                        @php($officer = $item['officer'])
                                        @php($nama = $officer->student?->user?->name)
                                        <article class="class-org-node">
                                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[var(--color-accent)]">{{ $item['label'] }}</p>
                                            <div class="class-org-head">
                                                <div class="class-org-avatar">{{ $getInitials($nama) }}</div>
                                                <div>
                                                    <p class="text-base font-bold leading-tight text-slate-900">{{ $nama }}</p>
                                                    <p class="mt-1 text-sm text-slate-600">NIS: {{ $officer->student?->nis ?? '-' }}</p>
                                                </div>
                                            </div>
                                            <form method="POST" action="{{ route('guru.struktur-kelas.dismiss', $officer) }}" class="mt-3">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100">Berhentikan</button>
                                            </form>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($anggota->isNotEmpty())
                            <div class="class-org-connector-v"></div>
                            <div class="class-org-row-shell">
                                <div class="class-org-row-line"></div>
                                <div class="class-org-row">
                                    @foreach($anggota as $member)
                                        @php($nama = $member->student?->user?->name)
                                        <article class="class-org-node class-org-node--member">
                                            <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">Anggota Kelas</p>
                                            <div class="class-org-head">
                                                <div class="class-org-avatar">{{ $getInitials($nama) }}</div>
                                                <div>
                                                    <p class="text-sm font-bold leading-tight text-slate-900">{{ $nama }}</p>
                                                    <p class="mt-1 text-xs text-slate-600">NIS: {{ $member->student?->nis ?? '-' }}</p>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <p class="rounded-xl bg-slate-50 px-4 py-3 text-sm text-slate-600">Belum ada jabatan kelas yang ditetapkan. Silakan tunjuk ketua, pengurus inti, dan anggota.</p>
            @endif
        </section>

        <section class="surface-card p-5">
            <h3 class="text-base font-semibold text-[var(--color-primary)]">Daftar Siswa Kelas & Jabatan Aktif</h3>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-slate-500">
                            <th class="pb-3">NIS</th>
                            <th class="pb-3">Nama</th>
                            <th class="pb-3">Jabatan Aktif</th>
                            <th class="pb-3 text-right">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            @php($roleKey = $studentRoleMap[$student->student_id] ?? null)
                            <tr class="border-t border-slate-200">
                                <td class="py-3 text-slate-700">{{ $student->nis }}</td>
                                <td class="py-3 text-slate-900">{{ $student->nama_siswa }}</td>
                                <td class="py-3">
                                    @if($roleKey)
                                        <span class="rounded-full bg-sky-100 px-2.5 py-1 text-xs font-semibold text-sky-700">{{ $roleLabels[$roleKey] ?? ucfirst($roleKey) }}</span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">Belum Ada Jabatan</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right">
                                    <form method="POST" action="{{ route('guru.struktur-kelas.assign') }}" class="inline-flex items-center gap-2">
                                        @csrf
                                        <input type="hidden" name="school_class_id" value="{{ $selectedClassId }}">
                                        <input type="hidden" name="student_id" value="{{ $student->student_id }}">
                                        <select name="jabatan" onchange="this.form.submit()" class="rounded-lg border-slate-300 px-2 py-1.5 text-xs font-semibold text-slate-700">
                                            <option value="anggota" @selected($roleKey === 'anggota')>Jadikan Anggota</option>
                                            <option value="ketua_kelas" @selected($roleKey === 'ketua_kelas')>Angkat Ketua Kelas</option>
                                            <option value="wakil_ketua" @selected($roleKey === 'wakil_ketua')>Angkat Wakil Ketua</option>
                                            <option value="sekretaris" @selected($roleKey === 'sekretaris')>Angkat Sekretaris</option>
                                            <option value="bendahara" @selected($roleKey === 'bendahara')>Angkat Bendahara</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-slate-500">Belum ada data siswa pada kelas ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
