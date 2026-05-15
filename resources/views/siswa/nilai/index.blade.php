@extends('layouts.dashboard')
@section('title', 'Nilai Siswa')
@section('heading', 'Nilai')
@section('sidebar') @include('siswa.partials.sidebar') @endsection
@section('content')
<div class="rounded-2xl bg-white p-5 shadow-sm">
    <div class="mb-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-slate-500">Nilai Akhir Wali Kelas</p>
        @if($nilaiWaliKelas)
            <p class="mt-2 text-2xl font-bold text-[var(--color-primary)]">{{ number_format($nilaiWaliKelas->nilai_akhir, 2) }} ({{ $nilaiWaliKelas->akreditasi }})</p>
            <p class="mt-1 text-sm text-slate-600">Semester: {{ ucfirst($nilaiWaliKelas->semester) }} | Tahun Ajaran: {{ $nilaiWaliKelas->tahun_ajaran }}</p>
            @if($nilaiWaliKelas->catatan)
                <p class="mt-1 text-sm text-slate-600">Catatan: {{ $nilaiWaliKelas->catatan }}</p>
            @endif
        @else
            <p class="mt-2 text-sm text-slate-600">Nilai wali kelas belum tersedia.</p>
        @endif
    </div>
    <canvas id="nilaiChart" class="mb-6"></canvas>
    <table class="w-full text-sm"><thead><tr><th class="text-left">Nilai Akhir</th><th>Akreditasi</th></tr></thead><tbody>
    @foreach($items as $item)
    <tr class="border-t"><td class="py-2">{{ $item->nilai_akhir }}</td><td>{{ $item->akreditasi }}</td></tr>
    @endforeach
    </tbody></table>
    <div class="mt-4">{{ $items->links() }}</div>
</div>
@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('nilaiChart'), {
    type: 'bar',
    data: { labels: [@foreach($items as $it)'{{ $loop->iteration }}',@endforeach], datasets: [{ label: 'Nilai', data: [@foreach($items as $it){{ $it->nilai_akhir }},@endforeach], backgroundColor: '#1E3A5F' }] },
    options: { animation: { duration: 1200 } }
});
</script>
@endpush
