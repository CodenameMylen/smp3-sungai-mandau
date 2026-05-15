<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guru\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        return view('guru.profil.edit', [
            'user' => auth()->user()->load('teacher.jurusan', 'teacher.subJurusan'),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();
        $teacher = $user->teacher;

        $userData = collect($data)->only(['name', 'email', 'no_hp', 'alamat'])->toArray();
        $teacherData = collect($data)->only([
            'tempat_lahir',
            'tanggal_lahir',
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

            $userData['foto_profil'] = $request->file('foto_profil')->store('profil/guru', 'public');
        }

        DB::transaction(function () use ($user, $teacher, $userData, $teacherData): void {
            $user->update($userData);

            if ($teacher) {
                $teacher->update($teacherData);
            }
        });

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
