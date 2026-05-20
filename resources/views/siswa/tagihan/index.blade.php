@extends('layouts.dashboard')
@section('title', 'Tagihan Siswa')
@section('heading', 'Tagihan Sekolah')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
@if($errors->any())
    <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
        <ul class="space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
@php
    $student = auth()->user()->student;
    $studentName = auth()->user()->name ?: 'Muhammad Rizky Pratama';
    $nis = $student?->nis ?: '222310145';
    
    // Random Indonesian student profile fallback
    $jenisKelamin = 'Laki-laki';
    $agama = 'Islam';
    $tanggalLahir = $student?->tanggal_lahir ? $student->tanggal_lahir->format('d F Y') : '15 Oktober 2007';
@endphp

<div class="surface-card p-6 mb-6">
    <div class="flex items-center gap-4">
        <div class="h-12 w-12 rounded-full bg-[var(--color-primary)] flex items-center justify-center text-white font-bold text-lg">
            {{ strtoupper(substr($studentName, 0, 2)) }}
        </div>
        <div>
            <h2 class="text-xl font-bold text-slate-900">{{ $studentName }}</h2>
            <p class="text-sm text-slate-500">NIS: {{ $nis }}</p>
        </div>
    </div>
    
    <hr class="my-4 border-slate-200" />
    
    <div class="grid gap-4 sm:grid-cols-3 text-sm">
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Jenis Kelamin</p>
            <p class="mt-1 font-semibold text-slate-900">{{ $jenisKelamin }}</p>
        </div>
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Agama</p>
            <p class="mt-1 font-semibold text-slate-900">{{ $agama }}</p>
        </div>
        <div class="rounded-xl bg-slate-50 p-3">
            <p class="text-slate-500 text-xs font-semibold uppercase tracking-wider">Tanggal Lahir</p>
            <p class="mt-1 font-semibold text-slate-900">{{ $tanggalLahir }}</p>
        </div>
    </div>
</div>

<div class="grid gap-4 md:grid-cols-4">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Tagihan</p>
        <p class="mt-2 text-2xl font-bold text-slate-900">Rp. {{ number_format($summary['total_tagihan'], 0, ',', '.') }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Terbayar</p>
        <p class="mt-2 text-2xl font-bold text-emerald-700">Rp. {{ number_format($summary['total_terbayar'], 0, ',', '.') }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Sisa Tagihan</p>
        <p class="mt-2 text-2xl font-bold text-rose-700">Rp. {{ number_format($summary['total_sisa'], 0, ',', '.') }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Tagihan Aktif</p>
        <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ $summary['tagihan_aktif'] }}</p>
    </div>
</div>

<div class="mt-6 space-y-4">
    @forelse($items as $item)
        @php
            $sisaTagihan = max((float) $item->nominal - (float) $item->total_terbayar, 0);
            $persenTerbayar = $item->nominal > 0 ? min(100, round(($item->total_terbayar / $item->nominal) * 100)) : 0;
            $vaMasihAktif = $item->va_status === 'aktif' && $item->va_expired_at && $item->va_expired_at->isFuture();
            $statusLabel = match($item->status) {
                'lunas' => 'Lunas',
                'cicilan' => 'Cicilan',
                default => 'Belum Lunas',
            };
        @endphp
        <div class="surface-card p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h3 class="text-lg font-bold text-[var(--color-primary)]">{{ $item->nama_tagihan }}</h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Jenis: {{ $item->jenis_tagihan ?: 'Umum' }} | Jatuh Tempo: {{ optional($item->jatuh_tempo)->format('d M Y') ?? '-' }}
                    </p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->status === 'lunas' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'cicilan' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="mt-4 grid gap-3 text-sm md:grid-cols-3">
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-slate-500">Nominal Tagihan</p>
                    <p class="mt-1 font-semibold text-slate-900">Rp. {{ number_format($item->nominal, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-slate-500">Sudah Dibayar</p>
                    <p class="mt-1 font-semibold text-emerald-700">Rp. {{ number_format($item->total_terbayar, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl bg-slate-50 p-3">
                    <p class="text-slate-500">Sisa Pembayaran</p>
                    <p class="mt-1 font-semibold text-rose-700">Rp. {{ number_format($sisaTagihan, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="mt-4">
                <div class="mb-2 flex items-center justify-between text-xs text-slate-500">
                    <span>Progress Pembayaran</span>
                    <span>{{ $persenTerbayar }}%</span>
                </div>
                <div class="h-2 overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full bg-[var(--color-primary)]" style="width: {{ $persenTerbayar }}%"></div>
                </div>
            </div>

            @if($item->status !== 'lunas')
                <div class="mt-5 grid gap-4 xl:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 p-4">
                        <h4 class="text-sm font-semibold text-slate-900">Virtual Account</h4>
                        @if($item->va_number)
                            <div class="mt-3 rounded-lg bg-slate-50 p-3 text-sm">
                                <p class="text-slate-500">Bank</p>
                                <p class="font-semibold text-slate-900">{{ $item->va_bank ?? '-' }}</p>
                                <p class="mt-2 text-slate-500">Nomor VA</p>
                                <p class="font-semibold text-slate-900">{{ $item->va_number }}</p>
                                <p class="mt-2 text-slate-500">Berlaku sampai</p>
                                <p class="font-semibold text-slate-900">{{ optional($item->va_expired_at)->format('d M Y H:i') ?? '-' }}</p>
                            </div>
                        @else
                            <p class="mt-2 text-sm text-slate-500">Virtual account belum dibuat untuk tagihan ini.</p>
                        @endif

                        <form method="POST" action="{{ route('siswa.tagihan.va.generate', $item) }}" class="mt-3 space-y-3">
                            @csrf
                            <select name="bank" class="w-full rounded-lg border-slate-300 text-sm" required>
                                <option value="">Pilih Bank VA</option>
                                @foreach($supportedBanks as $bank)
                                    <option value="{{ $bank }}" @selected(old('bank') === $bank || $item->va_bank === $bank)>{{ $bank }}</option>
                                @endforeach
                            </select>
                            <button class="btn-brand w-full rounded-lg bg-[var(--color-primary)] px-4 py-2 text-sm font-semibold text-white">
                                {{ $vaMasihAktif ? 'Regenerasi VA' : 'Buat VA' }}
                            </button>
                        </form>
                    </div>

                    <div class="rounded-xl border border-slate-200 p-4">
                        <h4 class="text-sm font-semibold text-slate-900">Catat Pembayaran Transfer VA</h4>
                        @if($vaMasihAktif)
                            <form method="POST" action="{{ route('siswa.tagihan.va.pay', $item) }}" class="mt-3 space-y-3">
                                @csrf
                                <input type="number" min="1" max="{{ (int) $sisaTagihan }}" step="1" name="nominal_bayar" value="{{ (int) $sisaTagihan }}" class="w-full rounded-lg border-slate-300 text-sm" required>
                                <input type="text" name="nomor_referensi" placeholder="Nomor referensi transfer (opsional)" class="w-full rounded-lg border-slate-300 text-sm">
                                <textarea name="catatan" placeholder="Catatan pembayaran (opsional)" class="w-full rounded-lg border-slate-300 text-sm" rows="2"></textarea>
                                <button class="btn-brand w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white">
                                    Saya Sudah Transfer
                                </button>
                            </form>
                        @else
                            <p class="mt-2 text-sm text-slate-500">
                                Pembayaran hanya bisa dicatat jika VA aktif. Silakan buat VA baru terlebih dahulu.
                            </p>
                        @endif
                    </div>
                </div>
            @else
                <div class="mt-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                    Tagihan ini sudah lunas.
                </div>
            @endif
        </div>
    @empty
        <div class="surface-card p-8 text-center text-sm text-slate-500">
            Belum ada data tagihan untuk akun siswa ini.
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $items->links() }}</div>
@endsection
