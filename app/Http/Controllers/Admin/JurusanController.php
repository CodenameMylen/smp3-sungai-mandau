<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JurusanRequest;
use App\Models\Jurusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class JurusanController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Jurusan::class, 'jurusan');
    }

    public function index(): View
    {
        return view('admin.jurusan.index', [
            'items' => Jurusan::query()->with('subJurusans')->orderBy('kode')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.jurusan.create');
    }

    public function store(JurusanRequest $request): RedirectResponse
    {
        Jurusan::query()->create([
            ...$request->validated(),
            'slug' => Str::slug($request->nama),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function show(Jurusan $jurusan): View
    {
        return view('admin.jurusan.show', ['jurusan' => $jurusan->load('subJurusans')]);
    }

    public function edit(Jurusan $jurusan): View
    {
        return view('admin.jurusan.edit', ['jurusan' => $jurusan]);
    }

    public function update(JurusanRequest $request, Jurusan $jurusan): RedirectResponse
    {
        $jurusan->update([
            ...$request->validated(),
            'slug' => Str::slug($request->nama),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan): RedirectResponse
    {
        $jurusan->delete();

        return redirect()->route('admin.jurusan.index')->with('success', 'Jurusan berhasil dihapus.');
    }
}
