<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentAchievement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PencapaianController extends Controller
{
    public function index(): View
    {
        return view('admin.pencapaian.index', [
            'items' => StudentAchievement::query()->latest()->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'bidang' => ['required', 'string', 'max:100'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tingkat' => ['required', 'in:sekolah,kota,provinsi,nasional'],
            'tanggal' => ['nullable', 'date'],
        ]);

        StudentAchievement::query()->create([
            ...$request->only(['student_id', 'bidang', 'judul', 'deskripsi', 'tingkat', 'tanggal']),
            'created_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Pencapaian siswa berhasil disimpan.');
    }
}
