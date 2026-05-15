<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(News::class, 'beritum');
    }

    public function index(): View
    {
        return view('admin.berita.index', [
            'items' => News::query()->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        News::query()->create([
            'author_id' => $request->user()->id,
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul.'-'.time()),
            'ringkasan' => $request->ringkasan,
            'konten' => $request->konten,
            'gambar' => $request->hasFile('gambar') ? $request->file('gambar')->store('berita', 'public') : null,
            'is_published' => $request->boolean('is_published', true),
            'published_at' => now(),
        ]);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function show(News $beritum): View
    {
        return view('admin.berita.show', ['item' => $beritum]);
    }

    public function edit(News $beritum): View
    {
        return view('admin.berita.edit', ['item' => $beritum]);
    }

    public function update(Request $request, News $beritum): RedirectResponse
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $data = [
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul.'-'.$beritum->id),
            'ringkasan' => $request->ringkasan,
            'konten' => $request->konten,
            'is_published' => $request->boolean('is_published', true),
        ];

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $beritum->update($data);

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $beritum): RedirectResponse
    {
        $beritum->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }
}
