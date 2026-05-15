<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\BillPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagihanController extends Controller
{
    private const SUPPORTED_BANKS = ['BCA', 'BNI', 'BRI', 'MANDIRI'];

    public function index(): View
    {
        $student = auth()->user()->student;
        $studentId = $student?->id;

        if ($studentId) {
            Bill::query()
                ->where('student_id', $studentId)
                ->where('va_status', 'aktif')
                ->whereNotNull('va_expired_at')
                ->where('va_expired_at', '<', now())
                ->update(['va_status' => 'kedaluwarsa']);
        }

        $baseQuery = Bill::query()->where('student_id', $studentId);
        $totalTagihan = (float) (clone $baseQuery)->sum('nominal');
        $totalTerbayar = (float) (clone $baseQuery)->sum('total_terbayar');

        return view('siswa.tagihan.index', [
            'items' => (clone $baseQuery)->latest()->paginate(10),
            'summary' => [
                'total_tagihan' => $totalTagihan,
                'total_terbayar' => $totalTerbayar,
                'total_sisa' => max($totalTagihan - $totalTerbayar, 0),
                'tagihan_aktif' => (clone $baseQuery)->where('status', '!=', 'lunas')->count(),
            ],
            'supportedBanks' => self::SUPPORTED_BANKS,
        ]);
    }

    public function generateVirtualAccount(Request $request, Bill $bill): RedirectResponse
    {
        $student = $request->user()->student;

        if (!$student || $bill->student_id !== $student->id) {
            abort(403);
        }

        if ($bill->status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        $validated = $request->validate([
            'bank' => ['required', 'string', Rule::in(self::SUPPORTED_BANKS)],
        ]);

        $bank = strtoupper((string) $validated['bank']);
        $now = now();

        $bill->update([
            'va_bank' => $bank,
            'va_number' => $this->generateUniqueVirtualAccountNumber($bank, (int) $bill->id),
            'va_generated_at' => $now,
            'va_expired_at' => $now->copy()->addDay(),
            'va_status' => 'aktif',
        ]);

        return back()->with('success', 'Virtual account berhasil dibuat. Silakan transfer sebelum batas waktu berakhir.');
    }

    public function payViaVirtualAccount(Request $request, Bill $bill): RedirectResponse
    {
        $student = $request->user()->student;

        if (!$student || $bill->student_id !== $student->id) {
            abort(403);
        }

        if ($bill->status === 'lunas') {
            return back()->with('error', 'Tagihan ini sudah lunas.');
        }

        if ($bill->va_status !== 'aktif' || !$bill->va_number || !$bill->va_expired_at || $bill->va_expired_at->isPast()) {
            return back()->with('error', 'Virtual account belum aktif atau sudah kedaluwarsa. Silakan buat ulang VA terlebih dahulu.');
        }

        $validated = $request->validate([
            'nominal_bayar' => ['required', 'numeric', 'min:1'],
            'nomor_referensi' => ['nullable', 'string', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $nominalBayar = (float) $validated['nominal_bayar'];
        $sisaTagihan = max((float) $bill->nominal - (float) $bill->total_terbayar, 0);

        if ($nominalBayar > $sisaTagihan) {
            return back()->with('error', 'Nominal pembayaran melebihi sisa tagihan.');
        }

        DB::transaction(function () use ($bill, $nominalBayar, $validated): void {
            $newTotalTerbayar = min((float) $bill->total_terbayar + $nominalBayar, (float) $bill->nominal);
            $isLunas = $newTotalTerbayar >= (float) $bill->nominal;

            BillPayment::query()->create([
                'bill_id' => $bill->id,
                'nominal_bayar' => $nominalBayar,
                'tanggal_bayar' => now(),
                'metode_bayar' => 'virtual_account_'.$bill->va_bank,
                'nomor_referensi' => $validated['nomor_referensi'] ?: 'TRX-VA-'.$bill->va_bank.'-'.strtoupper(str()->random(8)),
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $bill->update([
                'total_terbayar' => $newTotalTerbayar,
                'status' => $isLunas ? 'lunas' : 'cicilan',
                'va_status' => $isLunas ? 'dibayar' : 'aktif',
            ]);
        });

        return back()->with('success', 'Pembayaran virtual account berhasil dicatat.');
    }

    public function riwayat(): View
    {
        $student = auth()->user()->student;

        $items = BillPayment::query()
            ->select('bill_payments.*', 'bills.nama_tagihan', 'bills.va_bank', 'bills.va_number')
            ->join('bills', 'bills.id', '=', 'bill_payments.bill_id')
            ->where('bills.student_id', $student?->id)
            ->orderByDesc('bill_payments.tanggal_bayar')
            ->paginate(10);

        $totalNominal = BillPayment::query()
            ->join('bills', 'bills.id', '=', 'bill_payments.bill_id')
            ->where('bills.student_id', $student?->id)
            ->sum('bill_payments.nominal_bayar');

        return view('siswa.tagihan.riwayat', [
            'items' => $items,
            'totalNominal' => (float) $totalNominal,
        ]);
    }

    private function generateUniqueVirtualAccountNumber(string $bank, int $billId): string
    {
        $prefixByBank = [
            'BCA' => '014',
            'BNI' => '009',
            'BRI' => '002',
            'MANDIRI' => '008',
        ];

        $prefix = $prefixByBank[$bank] ?? '999';
        $billSegment = str_pad((string) $billId, 4, '0', STR_PAD_LEFT);

        do {
            $candidate = $prefix.now()->format('ymd').$billSegment.random_int(1000, 9999);
        } while (Bill::query()->where('va_number', $candidate)->exists());

        return $candidate;
    }
}
