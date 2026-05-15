<?php

namespace App\Http\Requests\Public;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string'],
            'no_hp_siswa' => ['required', 'string', 'max:30'],
            'no_hp_orang_tua' => ['required', 'string', 'max:30'],
            'jurusan_id' => ['required', 'exists:jurusans,id'],
            'sub_jurusan_id' => [
                'required',
                Rule::exists('sub_jurusans', 'id')->where(fn ($query) => $query->where('jurusan_id', $this->input('jurusan_id'))),
            ],
            'nilai_bahasa_indonesia' => ['required', 'numeric', 'between:0,100'],
            'nilai_matematika' => ['required', 'numeric', 'between:0,100'],
            'nilai_ipa' => ['required', 'numeric', 'between:0,100'],
            'nilai_bahasa_inggris' => ['required', 'numeric', 'between:0,100'],
            'foto' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'file_kk' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'file_ijazah_smp' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_lengkap' => 'nama lengkap',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'no_hp_siswa' => 'no HP siswa',
            'no_hp_orang_tua' => 'no HP orang tua',
            'jurusan_id' => 'jurusan',
            'sub_jurusan_id' => 'sub-jurusan',
            'nilai_bahasa_indonesia' => 'nilai Bahasa Indonesia',
            'nilai_matematika' => 'nilai Matematika',
            'nilai_ipa' => 'nilai IPA',
            'nilai_bahasa_inggris' => 'nilai Bahasa Inggris',
            'file_kk' => 'file KK',
            'file_ijazah_smp' => 'file ijazah SMP',
        ];
    }
}
