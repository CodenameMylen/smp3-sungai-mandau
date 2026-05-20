<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\TeacherRegistrationRequest;
use App\Models\TeacherRegistration;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TeacherRegistrationController extends Controller
{
    public function create()
    {
        $registration = TeacherRegistration::where('user_id', auth()->id())->first();
        if ($registration && $registration->status !== 'revision_requested') {
            return redirect()->route('pendaftar.dashboard')->with('error', 'Anda sudah mendaftar dan tidak dapat mengisi form lagi.');
        }

        return view('public.daftar-guru', compact('registration'));
    }

    public function store(TeacherRegistrationRequest $request): RedirectResponse
    {
        $existing = TeacherRegistration::where('user_id', auth()->id())->first();
        if ($existing && $existing->status !== 'revision_requested') {
            return redirect()->route('pendaftar.dashboard')->with('error', 'Pendaftaran hanya bisa dilakukan satu kali.');
        }

        $data = $request->validated();
        $data['user_id'] = auth()->id();

        if ($request->hasFile('file_ktp')) {
            $data['file_ktp'] = $request->file('file_ktp')->store('registrasi/guru/ktp', 'public');
        }
        if ($request->hasFile('file_ijazah')) {
            $data['file_ijazah'] = $request->file('file_ijazah')->store('registrasi/guru/ijazah', 'public');
        }

        if ($existing && $existing->status === 'revision_requested') {
            $data['status'] = 'pending';
            $existing->update($data);
            $msg = 'Revisi pendaftaran guru berhasil dikirim. Tunggu verifikasi admin.';
        } else {
            TeacherRegistration::create($data);
            $msg = 'Pendaftaran guru berhasil dikirim. Tunggu verifikasi admin.';
        }

        return redirect()->route('pendaftar.dashboard')->with('success', $msg);
    }
}
