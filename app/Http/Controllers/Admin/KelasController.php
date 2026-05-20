<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KelasController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(SchoolClass::class, 'kela');
    }

    public function index(): View
    {
        return view('admin.kelas.index', [
            'items' => SchoolClass::with(['jurusan', 'subJurusan', 'waliKelas.user'])->latest()->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.kelas.create', [
            'jurusans' => \App\Models\Jurusan::query()->orderBy('nama')->get(),
            'subJurusans' => \App\Models\SubJurusan::query()->orderBy('nama')->get(),
            'teachers' => \App\Models\Teacher::query()->with('user')->get()->sortBy(fn($t) => $t->user->name),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'integer', 'min:1', 'max:3'],
            'semester' => ['required', 'string', 'max:10'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'jurusan_id' => ['nullable', 'exists:jurusans,id'],
            'sub_jurusan_id' => ['nullable', 'exists:sub_jurusans,id'],
            'wali_kelas_id' => ['nullable', 'exists:teachers,id'],
        ]);

        SchoolClass::query()->create($request->only(['nama', 'tingkat', 'semester', 'tahun_ajaran', 'jurusan_id', 'sub_jurusan_id', 'wali_kelas_id']));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function show(SchoolClass $kela): View
    {
        return view('admin.kelas.show', ['item' => $kela]);
    }

    public function edit(SchoolClass $kela): View
    {
        return view('admin.kelas.edit', [
            'item' => $kela,
            'jurusans' => \App\Models\Jurusan::query()->orderBy('nama')->get(),
            'subJurusans' => \App\Models\SubJurusan::query()->orderBy('nama')->get(),
            'teachers' => \App\Models\Teacher::query()->with('user')->get()->sortBy(fn($t) => $t->user->name),
        ]);
    }

    public function update(Request $request, SchoolClass $kela): RedirectResponse
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tingkat' => ['required', 'integer', 'min:1', 'max:3'],
            'semester' => ['required', 'string', 'max:10'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'jurusan_id' => ['nullable', 'exists:jurusans,id'],
            'sub_jurusan_id' => ['nullable', 'exists:sub_jurusans,id'],
            'wali_kelas_id' => ['nullable', 'exists:teachers,id'],
        ]);

        $kela->update($request->only(['nama', 'tingkat', 'semester', 'tahun_ajaran', 'jurusan_id', 'sub_jurusan_id', 'wali_kelas_id']));

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $kela): RedirectResponse
    {
        $kela->delete();

        return redirect()->route('admin.kelas.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
