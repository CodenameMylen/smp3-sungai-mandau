<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $jurusan = DB::table('jurusans')->orderBy('id')->first();

        $mapelUmum = [
            ['kode' => 'SMP-01', 'nama' => 'Pendidikan Agama dan Budi Pekerti'],
            ['kode' => 'SMP-02', 'nama' => 'Pendidikan Pancasila'],
            ['kode' => 'SMP-03', 'nama' => 'Bahasa Indonesia'],
            ['kode' => 'SMP-04', 'nama' => 'Matematika'],
            ['kode' => 'SMP-05', 'nama' => 'Ilmu Pengetahuan Alam (IPA)'],
            ['kode' => 'SMP-06', 'nama' => 'Ilmu Pengetahuan Sosial (IPS)'],
            ['kode' => 'SMP-07', 'nama' => 'Bahasa Inggris'],
            ['kode' => 'SMP-08', 'nama' => 'Informatika'],
            ['kode' => 'SMP-09', 'nama' => 'Pendidikan Jasmani, Olahraga, dan Kesehatan (PJOK)'],
            ['kode' => 'SMP-10', 'nama' => 'Seni Budaya dan Prakarya'],
        ];

        foreach ($mapelUmum as $subject) {
            DB::table('subjects')->updateOrInsert(
                ['kode' => $subject['kode']],
                [
                    'jurusan_id' => $jurusan?->id,
                    'nama' => $subject['nama'],
                    'deskripsi' => 'Mata pelajaran Kurikulum Merdeka SMP Negeri 3 Sungai Mandau.',
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
