<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = DB::table('users')->where('email', 'admin@smkadiwiyata.sch.id')->first();
        if (! $admin) {
            return;
        }

        $beritaItems = [
            [
                'judul' => 'SMK Adiwiyata Buka Program Kelas Industri Tahun Ajaran Baru',
                'ringkasan' => 'Program kelas industri resmi dibuka untuk memperkuat kesiapan lulusan menghadapi kebutuhan dunia kerja.',
                'konten' => 'SMK Adiwiyata meluncurkan program kelas industri melalui kolaborasi dengan mitra dunia usaha. Program ini difokuskan pada pembelajaran berbasis proyek dan sertifikasi kompetensi.',
            ],
            [
                'judul' => 'Siswa Jurusan TKJ Raih Juara Lomba Jaringan Tingkat Kota',
                'ringkasan' => 'Tim siswa berhasil meraih juara dalam kompetisi konfigurasi jaringan tingkat kota.',
                'konten' => 'Prestasi ini menunjukkan kemampuan teknis siswa dalam menyusun topologi, konfigurasi server, serta troubleshooting jaringan pada skenario industri.',
            ],
            [
                'judul' => 'Workshop Karier dan Magang Bersama Mitra Industri',
                'ringkasan' => 'Kegiatan pembekalan karier dan magang diikuti seluruh siswa kelas akhir.',
                'konten' => 'Workshop membahas etika kerja, komunikasi profesional, simulasi wawancara, dan persiapan administrasi magang agar siswa lebih siap memasuki dunia kerja.',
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
            ['nama' => 'Layanan Administrasi Akademik', 'deskripsi' => 'Pengurusan surat aktif sekolah, legalisir dokumen, dan layanan data akademik siswa.'],
            ['nama' => 'Bimbingan Konseling', 'deskripsi' => 'Pendampingan psikologis, akademik, dan pengembangan minat bakat siswa.'],
            ['nama' => 'Unit Kesehatan Sekolah', 'deskripsi' => 'Layanan kesehatan dasar, edukasi hidup sehat, serta penanganan awal siswa.'],
            ['nama' => 'Perpustakaan Digital', 'deskripsi' => 'Akses koleksi buku digital, referensi pembelajaran, dan ruang baca terintegrasi.'],
            ['nama' => 'Pusat Informasi Magang', 'deskripsi' => 'Informasi penempatan praktik kerja lapangan, jadwal pembekalan, dan evaluasi magang.'],
            ['nama' => 'Layanan Karier Alumni', 'deskripsi' => 'Pendataan alumni, publikasi lowongan kerja, dan pelatihan kesiapan kerja.'],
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
            ['nama' => 'Paskibra', 'deskripsi' => 'Pembinaan kedisiplinan, kepemimpinan, dan keterampilan baris-berbaris.', 'pembina' => 'Bapak Rudi Hartono'],
            ['nama' => 'Futsal', 'deskripsi' => 'Pembinaan olahraga futsal untuk kompetisi antar sekolah dan turnamen daerah.', 'pembina' => 'Ibu Sinta Purnama'],
            ['nama' => 'Sepak Bola', 'deskripsi' => 'Pelatihan teknik, strategi permainan, dan sportivitas dalam kompetisi sepak bola.', 'pembina' => 'Bapak Eko Prasetyo'],
            ['nama' => 'Basket', 'deskripsi' => 'Pembinaan keterampilan permainan basket, stamina, dan kerja sama tim.', 'pembina' => 'Ibu Rani Wulandari'],
            ['nama' => 'Taekwondo', 'deskripsi' => 'Pembinaan bela diri taekwondo untuk kebugaran, disiplin, dan prestasi pertandingan.', 'pembina' => 'Bapak Dimas Nugroho'],
            ['nama' => 'Voli', 'deskripsi' => 'Pelatihan teknik dasar hingga lanjutan bola voli untuk tim putra dan putri.', 'pembina' => 'Ibu Laila Kurnia'],
            ['nama' => 'Badminton', 'deskripsi' => 'Pengembangan kemampuan bulutangkis untuk kejuaraan antar pelajar.', 'pembina' => 'Bapak Andri Saputra'],
            ['nama' => 'Pramuka', 'deskripsi' => 'Penguatan karakter, kepemimpinan, dan keterampilan hidup melalui kegiatan kepramukaan.', 'pembina' => 'Ibu Sari Fitri'],
            ['nama' => 'PMR', 'deskripsi' => 'Pembinaan kepedulian sosial, pertolongan pertama, dan edukasi kesehatan.', 'pembina' => 'Ibu Nita Handayani'],
            ['nama' => 'RoboTech Club', 'deskripsi' => 'Ekstrakurikuler teknologi robotika dan otomasi untuk siswa lintas jurusan.', 'pembina' => 'Bapak Arif Setiawan'],
            ['nama' => 'KIR Sains', 'deskripsi' => 'Kelompok ilmiah remaja untuk riset sederhana, eksperimen, dan lomba karya ilmiah.', 'pembina' => 'Ibu Dian Maharani'],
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
            'Paskibra' => [
                ['judul' => 'Juara 2 Lomba PBB Tingkat Kota', 'deskripsi' => 'Tim Paskibra meraih Juara 2 pada lomba baris-berbaris tingkat kota.', 'tingkat' => 'kota'],
            ],
            'Futsal' => [
                ['judul' => 'Juara 1 Futsal Antar SMK', 'deskripsi' => 'Tim futsal menjuarai turnamen antar SMK se-kota.', 'tingkat' => 'kota'],
            ],
            'Sepak Bola' => [
                ['judul' => 'Semifinal Liga Pelajar', 'deskripsi' => 'Tim sepak bola mencapai semifinal liga pelajar tingkat provinsi.', 'tingkat' => 'provinsi'],
            ],
            'Basket' => [
                ['judul' => 'Runner Up Basket Putra', 'deskripsi' => 'Tim basket putra memperoleh juara 2 pada kompetisi basket pelajar.', 'tingkat' => 'kota'],
            ],
            'Taekwondo' => [
                ['judul' => 'Medali Emas Kejurda Taekwondo', 'deskripsi' => 'Atlet taekwondo sekolah meraih medali emas kategori pelajar.', 'tingkat' => 'provinsi'],
            ],
            'RoboTech Club' => [
                ['judul' => 'Finalis Kompetisi Robotika Pelajar', 'deskripsi' => 'Tim RoboTech berhasil masuk final kompetisi robotika pelajar tingkat provinsi.', 'tingkat' => 'provinsi'],
            ],
            'KIR Sains' => [
                ['judul' => 'Juara Karya Ilmiah Remaja', 'deskripsi' => 'Tim KIR meraih penghargaan karya ilmiah inovatif tingkat kota.', 'tingkat' => 'kota'],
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
