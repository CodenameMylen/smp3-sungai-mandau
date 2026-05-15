@extends('layouts.dashboard')
@section('title', 'Riwayat Pembayaran')
@section('heading', 'Riwayat Pembayaran Tagihan')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="grid gap-4 md:grid-cols-2">
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Transaksi</p>
        <p class="mt-2 text-3xl font-bold text-[var(--color-primary)]">{{ $items->total() }}</p>
    </div>
    <div class="surface-card p-5">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Total Nominal Pembayaran</p>
        <p class="mt-2 text-2xl font-bold text-emerald-700">Rp. {{ number_format($totalNominal, 0, ',', '.') }}</p>
    </div>
</div>

<div class="surface-card mt-6 p-5">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-slate-500">
                    <th class="pb-3">Tagihan</th>
                    <th class="pb-3">Nominal Bayar</th>
                    <th class="pb-3">Tanggal Bayar</th>
                    <th class="pb-3">Metode</th>
                    <th class="pb-3">VA</th>
                    <th class="pb-3">Referensi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                    <tr class="border-t border-slate-200">
                        <td class="py-3 font-medium text-slate-900">{{ $item->nama_tagihan }}</td>
                        <td class="py-3 text-slate-700">Rp. {{ number_format($item->nominal_bayar, 0, ',', '.') }}</td>
                        <td class="py-3 text-slate-700">{{ optional($item->tanggal_bayar)->format('d M Y H:i') }}</td>
                        <td class="py-3 text-slate-700">
                            {{ $item->metode_bayar ? str_replace('_', ' ', strtoupper($item->metode_bayar)) : '-' }}
                        </td>
                        <td class="py-3 text-slate-700">
                            @if($item->va_bank && $item->va_number)
                                {{ $item->va_bank }} - {{ $item->va_number }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 text-slate-700">{{ $item->nomor_referensi ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-slate-500">Belum ada riwayat pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
