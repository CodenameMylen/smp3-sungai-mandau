<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(): View
    {
        return view('admin.jadwal.index', [
            'items' => Schedule::query()->latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'teacher_subject_class_id' => ['required', 'exists:teacher_subject_classes,id'],
            'hari_ke' => ['required', 'integer', 'min:1', 'max:7'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required'],
            'ruangan' => ['nullable', 'string', 'max:100'],
        ]);

        Schedule::query()->create($request->only(['teacher_subject_class_id', 'hari_ke', 'jam_mulai', 'jam_selesai', 'ruangan']));

        return back()->with('success', 'Jadwal berhasil disimpan.');
    }
}
