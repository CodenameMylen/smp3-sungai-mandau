<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\JurusanDetail;
use Illuminate\Database\Seeder;

class JurusanDetailSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Program Reguler (Kurikulum Merdeka)' => [
                'deskripsi_singkat' => 'Program pendidikan jenjang Sekolah Menengah Pertama (Kelas VII, VIII, dan IX) berbasis Kurikulum Merdeka di SMP Negeri 3 Sungai Mandau, Kecamatan Sungai Mandau, Kabupaten Siak.',
                'program_pembelajaran' => [
                    'Kurikulum Merdeka (Fase D)',
                    'Projek Penguatan Profil Pelajar Pancasila (P5)',
                    'Literasi dan Numerasi Terpadu',
                    'Pembinaan Kokurikuler & Ekstrakurikuler',
                ],
                'tempat_magang' => [
                    'Praktikum Laboratorium IPA & Komputer Sekolah',
                    'Kegiatan Kokurikuler & OSIS',
                ],
                'prospek_karier' => [
                    'Melanjutkan ke SMA / SMK / MA Unggulan',
                    'Pengembangan Minat Akademik & Non-Akademik',
                ],
                'sertifikasi_kompetensi' => [
                    'Rapor Projek Profil Pelajar Pancasila',
                    'Ijazah SMP Negeri 3 Sungai Mandau',
                ],
                'fasilitas' => [
                    'Ruang Kelas VII, VIII, dan IX',
                    'Laboratorium Sekolah',
                    'Perpustakaan & Unit Kesehatan Sekolah (UKS)',
                ],
            ],
        ];

        foreach ($data as $namaJurusan => $detail) {
            $jurusan = Jurusan::query()->where('nama', $namaJurusan)->first();
            if (! $jurusan) {
                continue;
            }

            JurusanDetail::query()->updateOrCreate(
                ['jurusan_id' => $jurusan->id],
                $detail
            );
        }
    }
}
