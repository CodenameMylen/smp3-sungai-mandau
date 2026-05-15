<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolHoliday;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HariLiburController extends Controller
{
    public function index(): View
    {
        return view('admin.hari-libur.index', [
            'items' => SchoolHoliday::query()
                ->orderByDesc('tanggal_mulai')
                ->orderByDesc('id')
                ->paginate(20),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        SchoolHoliday::query()->create($data);

        return back()->with('success', 'Hari libur berhasil ditambahkan.');
    }

    public function update(Request $request, SchoolHoliday $schoolHoliday): RedirectResponse
    {
        $data = $this->validatedData($request);

        $schoolHoliday->update($data);

        return back()->with('success', 'Hari libur berhasil diperbarui.');
    }

    public function destroy(SchoolHoliday $schoolHoliday): RedirectResponse
    {
        $schoolHoliday->delete();

        return back()->with('success', 'Hari libur berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'kategori' => ['required', 'in:nasional,sekolah'],
            'keterangan' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return array_merge($validated, [
            'is_active' => $request->boolean('is_active'),
        ]);
    }
}
