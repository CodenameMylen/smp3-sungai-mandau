<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilSekolahController extends Controller
{
    public function edit(): View
    {
        return view('admin.profil-sekolah.edit', [
            'profil' => SchoolProfile::query()->first(),
            'kontak' => ContactSetting::query()->first(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'google_maps_embed' => ['nullable', 'string'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
        ]);

        $profileData = $request->only(['nama_sekolah', 'alamat', 'email', 'telepon', 'visi', 'misi', 'google_maps_embed']);

        if ($request->hasFile('logo')) {
            $profileData['logo'] = $request->file('logo')->store('profil-sekolah', 'public');
        }

        SchoolProfile::query()->updateOrCreate(['id' => 1], $profileData);

        ContactSetting::query()->updateOrCreate(
            ['id' => 1],
            $request->only(['whatsapp_number', 'email', 'facebook', 'instagram', 'youtube'])
        );

        return back()->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
