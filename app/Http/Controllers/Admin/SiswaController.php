<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaController extends Controller
{
    public function index(Request $request): View
    {
        $items = Student::query()->with('user', 'jurusan');

        if ($request->filled('jurusan_id')) {
            $items->where('jurusan_id', $request->integer('jurusan_id'));
        }

        return view('admin.siswa.index', [
            'items' => $items->paginate(15),
        ]);
    }

    public function show(Student $student): View
    {
        return view('admin.siswa.show', [
            'student' => $student->load('user', 'jurusan'),
            'tagihan' => Bill::query()->where('student_id', $student->id)->latest()->paginate(10),
        ]);
    }

    public function storeBill(Request $request, Student $student): RedirectResponse
    {
        $request->validate([
            'nama_tagihan' => ['required', 'string', 'max:255'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'jatuh_tempo' => ['nullable', 'date'],
        ]);

        Bill::query()->create([
            'student_id' => $student->id,
            'nama_tagihan' => $request->nama_tagihan,
            'jenis_tagihan' => $request->jenis_tagihan,
            'nominal' => $request->nominal,
            'jatuh_tempo' => $request->jatuh_tempo,
            'status' => 'belum_lunas',
        ]);

        return back()->with('success', 'Tagihan berhasil ditambahkan.');
    }
}
