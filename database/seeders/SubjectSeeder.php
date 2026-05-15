<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $mapelUmum = [
            ['kode' => 'UMUM-01', 'nama' => 'Pendidikan Agama dan Budi Pekerti'],
            ['kode' => 'UMUM-02', 'nama' => 'Pendidikan Pancasila'],
            ['kode' => 'UMUM-03', 'nama' => 'Bahasa Indonesia'],
            ['kode' => 'UMUM-04', 'nama' => 'Matematika'],
            ['kode' => 'UMUM-05', 'nama' => 'Bahasa Inggris'],
            ['kode' => 'UMUM-06', 'nama' => 'Informatika Dasar'],
        ];

        foreach ($mapelUmum as $subject) {
            DB::table('subjects')->updateOrInsert(
                ['kode' => $subject['kode']],
                [
                    'jurusan_id' => null,
                    'nama' => $subject['nama'],
                    'deskripsi' => 'Mata pelajaran umum untuk seluruh jurusan.',
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }

        $mapelPerJurusan = [
            '1' => [
                'Gambar Teknik Konstruksi',
                'Teknologi Bahan Bangunan',
                'Dasar-dasar Konstruksi Bangunan',
                'Perencanaan Konstruksi Perumahan',
                'K3 Konstruksi',
            ],
            '2' => [
                'Dasar Gambar Arsitektur',
                'Pemodelan Informasi Bangunan (BIM)',
                'Estimasi Biaya Konstruksi',
                'Aplikasi CAD Bangunan',
                'Dokumentasi Teknis Bangunan',
            ],
            '3' => [
                'Dasar Teknik Pemesinan',
                'Gambar Teknik Mesin',
                'Proses Bubut dan Frais',
                'Pengukuran Presisi',
                'Perawatan Mesin Industri',
            ],
            '4' => [
                'Dasar Sistem Kendaraan',
                'Pemeliharaan Mesin Otomotif',
                'Kelistrikan Kendaraan',
                'Teknologi Sepeda Motor',
                'Perbaikan Bodi dan Cat Kendaraan',
            ],
            '5' => [
                'Dasar Teknik Pengelasan',
                'Praktik Las SMAW',
                'Praktik Las GMAW/GTAW',
                'Teknik Fabrikasi Logam',
                'Inspeksi Hasil Las',
            ],
            '6' => [
                'Dasar Elektronika',
                'Rangkaian Audio Video',
                'Elektronika Industri',
                'Mikrokontroler dan Sistem Embedded',
                'Perawatan Perangkat Elektronika',
            ],
            '7' => [
                'Dasar Kimia Analisis',
                'Teknik Sampling Laboratorium',
                'Analisis Instrumen',
                'Validasi Metode Uji',
                'K3 Laboratorium Kimia',
            ],
            '8' => [
                'Dasar Proses Industri Kimia',
                'Operasi Teknik Kimia',
                'Pengendalian Proses',
                'Pengolahan Limbah Industri',
                'Keselamatan Proses Industri',
            ],
            '9' => [
                'Dasar Ketenagalistrikan',
                'Instalasi Tenaga Listrik',
                'Jaringan Distribusi Tenaga Listrik',
                'Sistem Pendingin dan Tata Udara',
                'Proteksi dan Pengukuran Listrik',
            ],
            '10' => [
                'Dasar Survei dan Pemetaan',
                'Pengukuran Geospasial',
                'Pengolahan Data Geomatika',
                'Sistem Informasi Geografis',
                'Fotogrametri Dasar',
            ],
            '11' => [
                'Algoritma dan Pemrograman',
                'Pemrograman Web',
                'Pengembangan Aplikasi Mobile',
                'Basis Data',
                'Pengembangan Gim Dasar',
            ],
            '12' => [
                'Dasar Jaringan Komputer',
                'Administrasi Sistem Jaringan',
                'Keamanan Jaringan',
                'Teknologi Telekomunikasi',
                'Manajemen Server dan Cloud Dasar',
            ],
        ];

        foreach ($mapelPerJurusan as $kodeJurusan => $subjects) {
            $jurusan = DB::table('jurusans')->where('kode', $kodeJurusan)->first();

            if (! $jurusan) {
                continue;
            }

            foreach ($subjects as $index => $subjectName) {
                $subjectCode = sprintf('J%s-%02d', str_pad($kodeJurusan, 2, '0', STR_PAD_LEFT), $index + 1);

                DB::table('subjects')->updateOrInsert(
                    ['kode' => $subjectCode],
                    [
                        'jurusan_id' => $jurusan->id,
                        'nama' => $subjectName,
                        'deskripsi' => 'Mata pelajaran produktif jurusan '.$jurusan->nama.'.',
                        'is_active' => true,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
