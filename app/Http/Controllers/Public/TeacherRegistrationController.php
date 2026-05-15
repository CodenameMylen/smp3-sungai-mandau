<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\TeacherRegistrationRequest;
use App\Models\TeacherRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeacherRegistrationController extends Controller
{
    public function create(): View
    {
        return view('public.daftar-guru');
    }

    public function store(TeacherRegistrationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['file_ktp'] = $request->file('file_ktp')->store('registrasi/guru/ktp', 'public');
        $data['file_ijazah'] = $request->file('file_ijazah')->store('registrasi/guru/ijazah', 'public');

        TeacherRegistration::query()->create($data);

        return redirect()->route('daftar-guru.create')->with('success', 'Pendaftaran guru berhasil dikirim. Tunggu verifikasi admin.');
    }
}
