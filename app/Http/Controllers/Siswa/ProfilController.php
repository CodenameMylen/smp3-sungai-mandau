<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        return view('siswa.profil.edit', [
            'user' => auth()->user()->load('student.jurusan', 'student.subJurusan', 'student.schoolClass'),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $student = $user->student;

        $userData = collect($data)->only(['name', 'email', 'no_hp', 'alamat'])->toArray();
        $studentData = collect($data)->only([
            'tempat_lahir',
            'tanggal_lahir',
            'no_hp_orang_tua',
            'alamat_tinggal',
            'nama_ayah',
            'tempat_lahir_ayah',
            'tanggal_lahir_ayah',
            'pekerjaan_ayah',
            'nama_ibu',
            'tempat_lahir_ibu',
            'tanggal_lahir_ibu',
            'pekerjaan_ibu',
            'nama_wali',
            'hubungan_wali',
            'no_hp_wali',
        ])->toArray();

        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $userData['foto_profil'] = $request->file('foto_profil')->store('profil/siswa', 'public');
        }

        DB::transaction(function () use ($user, $student, $userData, $studentData): void {
            $user->update($userData);

            if ($student) {
                $student->update($studentData);
            }
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
