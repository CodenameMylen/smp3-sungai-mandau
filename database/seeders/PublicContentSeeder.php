<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DB::table('users')->where('email', 'admin@smpn3sungaimandau.sch.id')->first();
        if (! $admin) {
            return;
        }

        $beritaItems = [
            [
                'judul' => 'SMP Negeri 3 Sungai Mandau Buka Penerimaan Peserta Didik Baru (PPDB)',
                'ringkasan' => 'Pendaftaran peserta didik baru Tahun Pelajaran 2025/2026 resmi dibuka untuk calon siswa kelas VII.',
                'konten' => 'SMP Negeri 3 Sungai Mandau Kecamatan Sungai Mandau Kabupaten Siak resmi membuka pendaftaran peserta didik baru melalui portal sistem informasi sekolah secara daring.',
            ],
            [
                'judul' => 'Kegiatan Kokurikuler & P5 Siswa Kelas VII, VIII, dan IX',
                'ringkasan' => 'Seluruh siswa SMP Negeri 3 Sungai Mandau mengikuti kegiatan kokurikuler penguatan karakter.',
                'konten' => 'Kegiatan kokurikuler dipandu langsung oleh koordinator dan wali kelas untuk melatih kedisiplinan, kerja sama tim, dan kreativitas peserta didik.',
            ],
            [
                'judul' => 'Pembinaan OSIS dan Persiapan Lomba Antar Sekolah Kabupaten Siak',
                'ringkasan' => 'Pengurus OSIS dan tim ekstrakurikuler rutin melaksanakan latihan terjadwal.',
                'konten' => 'Melalui pembinaan OSIS dan ekstrakurikuler sekolah, siswa SMP Negeri 3 Sungai Mandau dipersiapkan untuk berprestasi di tingkat kecamatan dan kabupaten.',
            ],
        ];

        foreach ($beritaItems as $item) {
            DB::table('news')->updateOrInsert(
                ['slug' => Str::slug($item['judul'])],
                [
                    'author_id' => $admin->id,
                    'judul' => $item['judul'],
                    'ringkasan' => $item['ringkasan'],
                    'konten' => $item['konten'],
                    'is_published' => true,
                    'published_at' => now(),
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $layananItems = [
            ['nama' => 'Administrasi Kesiswaan', 'deskripsi' => 'Layanan pengurusan surat keterangan aktif sekolah, mutasi siswa, dan pendataan akademik.'],
            ['nama' => 'Tata Usaha Sekolah', 'deskripsi' => 'Layanan persuratan resmi, legalisir dokumen, dan arsip administrasi SMP Negeri 3 Sungai Mandau.'],
            ['nama' => 'Unit Kesehatan Sekolah (UKS)', 'deskripsi' => 'Layanan kesehatan dasar, edukasi hidup bersih sehat, dan penanganan awal siswa.'],
            ['nama' => 'Laboratorium Sekolah', 'deskripsi' => 'Fasilitas praktikum IPA dan komputer untuk menunjang pembelajaran siswa kelas VII, VIII, dan IX.'],
            ['nama' => 'Layanan Operasional Sekolah', 'deskripsi' => 'Pengelolaan data pokok pendidikan (Dapodik), absensi, serta layanan informasi akademik.'],
            ['nama' => 'Pembinaan OSIS & Kokurikuler', 'deskripsi' => 'Pendampingan kegiatan organisasi siswa, bakat minat, dan kegiatan kokurikuler.'],
        ];

        foreach ($layananItems as $item) {
            DB::table('school_services')->updateOrInsert(
                ['nama' => $item['nama']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $ekskulItems = [
            ['nama' => 'Pramuka', 'deskripsi' => 'Penguatan karakter, kepemimpinan, dan kemandirian peserta didik.', 'pembina' => 'Robiyanti, S.Pd.'],
            ['nama' => 'OSIS', 'deskripsi' => 'Organisasi Siswa Intra Sekolah untuk melatih kepemimpinan dan kegiatan kesiswaan.', 'pembina' => 'Robiyanti, S.Pd.'],
            ['nama' => 'PMR / UKS', 'deskripsi' => 'Pembinaan kepedulian sosial, pertolongan pertama, dan kesehatan lingkungan sekolah.', 'pembina' => 'Ronian, S.Pd.I.'],
            ['nama' => 'Kokurikuler & Literasi', 'deskripsi' => 'Kegiatan pengayaan pembelajaran, literasi, dan numerasi siswa.', 'pembina' => 'Desi Armayani, S.Pd.'],
            ['nama' => 'Futsal', 'deskripsi' => 'Pembinaan olahraga futsal dan sportivitas antar pelajar.', 'pembina' => 'Tarmizi, S.IP.'],
            ['nama' => 'Voli', 'deskripsi' => 'Latihan teknik dasar dan kerja sama tim bola voli.', 'pembina' => 'Benny Alfitri, S.Pd.'],
        ];

        foreach ($ekskulItems as $item) {
            DB::table('extracurriculars')->updateOrInsert(
                ['nama' => $item['nama']],
                [
                    'deskripsi' => $item['deskripsi'],
                    'pembina' => $item['pembina'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $achievementMap = [
            'Pramuka' => [
                ['judul' => 'Peserta Aktif Jambore Ranting Sungai Mandau', 'deskripsi' => 'Regu Pramuka SMP Negeri 3 Sungai Mandau berpartisipasi aktif dalam kegiatan Jambore Ranting.', 'tingkat' => 'kota'],
            ],
            'Futsal' => [
                ['judul' => 'Partisipasi Turnamen Pelajar Kecamatan Sungai Mandau', 'deskripsi' => 'Tim futsal sekolah mengikuti turnamen antar SMP se-Kecamatan Sungai Mandau.', 'tingkat' => 'kota'],
            ],
            'Kokurikuler & Literasi' => [
                ['judul' => 'Program Gerakan Literasi Sekolah', 'deskripsi' => 'Pelaksanaan pojok baca dan proyek literasi siswa kelas VII, VIII, dan IX.', 'tingkat' => 'kota'],
            ],
        ];

        foreach ($achievementMap as $namaEkskul => $achievementItems) {
            $ekskul = DB::table('extracurriculars')->where('nama', $namaEkskul)->first();
            if (! $ekskul) {
                continue;
            }

            foreach ($achievementItems as $item) {
                DB::table('extracurricular_achievements')->updateOrInsert(
                    ['extracurricular_id' => $ekskul->id, 'judul' => $item['judul']],
                    [
                        'deskripsi' => $item['deskripsi'],
                        'tingkat' => $item['tingkat'],
                        'tanggal' => now()->toDateString(),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
