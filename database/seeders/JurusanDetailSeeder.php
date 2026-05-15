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
            'Teknik Konstruksi & Perumahan' => [
                'deskripsi_singkat' => 'Fokus pada perencanaan, pelaksanaan, dan pengawasan konstruksi bangunan dan perumahan berstandar industri.',
                'program_pembelajaran' => ['Gambar Konstruksi Bangunan', 'Teknologi Bahan Bangunan', 'Estimasi Biaya Proyek', 'Manajemen Proyek Dasar'],
                'tempat_magang' => ['Kontraktor lokal Pekanbaru', 'Developer perumahan', 'Konsultan pengawas proyek'],
                'prospek_karier' => ['Estimator Proyek', 'Drafter Konstruksi', 'Pelaksana Lapangan', 'Teknisi Pengawasan Bangunan'],
                'sertifikasi_kompetensi' => ['Junior Drafter Konstruksi', 'Asisten Surveyor Konstruksi'],
                'fasilitas' => ['Studio gambar teknik', 'Perangkat ukur konstruksi', 'Lab simulasi proyek'],
            ],
            'Desain Permodelan & Informasi Bangunan' => [
                'deskripsi_singkat' => 'Mempelajari desain bangunan berbasis digital dan BIM untuk kebutuhan arsitektur modern.',
                'program_pembelajaran' => ['AutoCAD Dasar-Menengah', 'BIM Modeling', 'Rendering Arsitektural', 'Detail Engineering Design'],
                'tempat_magang' => ['Studio arsitek', 'Konsultan perencana', 'Perusahaan desain interior'],
                'prospek_karier' => ['BIM Modeler', 'Drafter Arsitektur', 'Visualizer 3D', 'Asisten Perencana Bangunan'],
                'sertifikasi_kompetensi' => ['Junior CAD Operator', 'BIM Drafting'],
                'fasilitas' => ['Lab desain komputer', 'Perangkat software CAD/BIM', 'Ruang presentasi desain'],
            ],
            'Teknik Mesin' => [
                'deskripsi_singkat' => 'Keahlian pemesinan produksi, perawatan mesin, dan manufaktur berbasis praktik bengkel.',
                'program_pembelajaran' => ['Mesin Bubut', 'Mesin Frais', 'CNC Dasar', 'Pengukuran Presisi'],
                'tempat_magang' => ['Workshop manufaktur', 'Industri komponen mesin', 'Bengkel teknik presisi'],
                'prospek_karier' => ['Operator Mesin CNC', 'Teknisi Produksi', 'Maintenance Mesin', 'Quality Control Mekanik'],
                'sertifikasi_kompetensi' => ['Operator Mesin Bubut', 'Operator CNC Level Dasar'],
                'fasilitas' => ['Bengkel mesin lengkap', 'Unit CNC training', 'Alat ukur presisi'],
            ],
            'Teknik Otomotif' => [
                'deskripsi_singkat' => 'Membekali kompetensi perawatan, perbaikan, dan diagnosis kendaraan ringan serta roda dua.',
                'program_pembelajaran' => ['Engine Tune Up', 'Kelistrikan Otomotif', 'Sistem Injeksi', 'Perawatan Chassis dan Rem'],
                'tempat_magang' => ['Dealer resmi otomotif', 'Bengkel umum', 'Workshop body repair'],
                'prospek_karier' => ['Teknisi Otomotif', 'Service Advisor', 'Inspector Kendaraan', 'Wirausaha Bengkel'],
                'sertifikasi_kompetensi' => ['Teknisi Kendaraan Ringan', 'Teknisi Sepeda Motor'],
                'fasilitas' => ['Bengkel otomotif', 'Unit engine stand', 'Scanner diagnosis kendaraan'],
            ],
            'Teknik Pengelasan & Fabrikasi Logam' => [
                'deskripsi_singkat' => 'Keahlian pengelasan dan fabrikasi logam untuk konstruksi, manufaktur, dan industri berat.',
                'program_pembelajaran' => ['SMAW', 'GMAW/MIG', 'GTAW/TIG', 'Fabrikasi Struktur Logam'],
                'tempat_magang' => ['Perusahaan fabrikasi', 'Galangan/kontraktor logam', 'Industri manufaktur'],
                'prospek_karier' => ['Welder Industri', 'Fitter', 'Quality Welding Inspector', 'Teknisi Fabrikasi'],
                'sertifikasi_kompetensi' => ['Welder Posisi 1G-3G', 'Asisten Fabrikator'],
                'fasilitas' => ['Booth pengelasan', 'Peralatan safety welding', 'Area praktik fabrikasi'],
            ],
            'Elektronika' => [
                'deskripsi_singkat' => 'Mempelajari elektronika analog-digital, perakitan, troubleshooting, hingga kontrol industri.',
                'program_pembelajaran' => ['Dasar Elektronika', 'Mikrokontroler', 'Perancangan PCB', 'Elektronika Industri'],
                'tempat_magang' => ['Perusahaan elektronik', 'Integrasi sistem kontrol', 'Workshop service device'],
                'prospek_karier' => ['Teknisi Elektronika', 'Operator Instrumentasi', 'Assembler PCB', 'Teknisi Kontrol'],
                'sertifikasi_kompetensi' => ['Junior Electronics Technician', 'Perakit PCB'],
                'fasilitas' => ['Lab elektronika', 'Kit mikrokontroler', 'Instrumen ukur elektronik'],
            ],
            'Kimia Analisis' => [
                'deskripsi_singkat' => 'Fokus pada analisis laboratorium, pengujian sampel, dan quality assurance berbasis SOP.',
                'program_pembelajaran' => ['Analisis Kimia Dasar', 'Instrumentasi Laboratorium', 'K3 Laboratorium', 'Validasi Metode Uji'],
                'tempat_magang' => ['Laboratorium uji mutu', 'Industri makanan & minuman', 'Laboratorium lingkungan'],
                'prospek_karier' => ['Analis Laboratorium', 'QC Analyst', 'Asisten Riset', 'Petugas Uji Sampel'],
                'sertifikasi_kompetensi' => ['Analis Kimia Muda', 'Operator Instrumen Lab'],
                'fasilitas' => ['Laboratorium kimia', 'Peralatan titrasi', 'Instrumentasi dasar analitik'],
            ],
            'Teknik Kimia Industri' => [
                'deskripsi_singkat' => 'Menyiapkan kompetensi pengolahan proses kimia industri skala pabrik dan utilitas proses.',
                'program_pembelajaran' => ['Unit Operasi Proses', 'Kontrol Proses Industri', 'Keselamatan Industri Kimia', 'Pengolahan Limbah'],
                'tempat_magang' => ['Industri kimia', 'Pabrik pengolahan', 'Perusahaan energi proses'],
                'prospek_karier' => ['Operator Proses', 'Teknisi Utility Plant', 'Operator Pengolahan Limbah', 'QC Proses'],
                'sertifikasi_kompetensi' => ['Operator Proses Industri Dasar', 'K3 Industri Kimia'],
                'fasilitas' => ['Mini plant proses', 'Lab kontrol proses', 'Peralatan simulasi industri'],
            ],
            'Ketenagalistrikan' => [
                'deskripsi_singkat' => 'Pembelajaran instalasi listrik, distribusi tenaga, hingga pendingin tata udara secara komprehensif.',
                'program_pembelajaran' => ['Instalasi Tenaga Listrik', 'Jaringan Distribusi', 'Panel Kontrol', 'Pendingin dan Tata Udara'],
                'tempat_magang' => ['Kontraktor instalasi listrik', 'Perusahaan utilitas energi', 'Workshop HVAC'],
                'prospek_karier' => ['Teknisi Instalasi', 'Teknisi Panel', 'Teknisi Jaringan Tenaga', 'Teknisi AC dan Refrigerasi'],
                'sertifikasi_kompetensi' => ['Junior Electrician', 'Teknisi Refrigerasi Dasar'],
                'fasilitas' => ['Lab kelistrikan', 'Mockup panel listrik', 'Lab pendingin dan AC'],
            ],
            'Teknik Geospasial' => [
                'deskripsi_singkat' => 'Mendalami survei pemetaan, pengolahan data spasial, dan GIS untuk kebutuhan pembangunan.',
                'program_pembelajaran' => ['Survei Terestris', 'Pemetaan Digital', 'Pengolahan Data GIS', 'Fotogrametri Dasar'],
                'tempat_magang' => ['Konsultan pemetaan', 'Instansi pertanahan', 'Perusahaan survey geospasial'],
                'prospek_karier' => ['Surveyor Pemetaan', 'Operator GIS', 'Asisten Kartografer', 'Teknisi Data Spasial'],
                'sertifikasi_kompetensi' => ['Junior Surveyor', 'Operator GIS Dasar'],
                'fasilitas' => ['Perangkat total station', 'Lab GIS', 'Perangkat GPS geodetik'],
            ],
            'Pengembangan Perangkat Lunak & Gim' => [
                'deskripsi_singkat' => 'Program unggulan pengembangan aplikasi, web, mobile, dan gim berbasis project real industri.',
                'program_pembelajaran' => ['Pemrograman Web', 'Pemrograman Mobile', 'Basis Data', 'Game Development Dasar'],
                'tempat_magang' => ['Software house', 'Startup teknologi', 'Tim pengembang aplikasi instansi'],
                'prospek_karier' => ['Junior Web Developer', 'Junior Mobile Developer', 'Game Programmer', 'QA Tester'],
                'sertifikasi_kompetensi' => ['Junior Programmer', 'Database Programmer Dasar'],
                'fasilitas' => ['Lab komputer modern', 'Server development', 'Ruang project kolaboratif'],
            ],
            'Teknik Jaringan Komputer & Telekomunikasi' => [
                'deskripsi_singkat' => 'Mempelajari instalasi, konfigurasi, keamanan, dan troubleshooting jaringan komputer serta telekomunikasi.',
                'program_pembelajaran' => ['Routing & Switching', 'Network Security Dasar', 'Administrasi Server', 'Fiber Optic Dasar'],
                'tempat_magang' => ['ISP lokal', 'Perusahaan integrator jaringan', 'Departemen IT perusahaan'],
                'prospek_karier' => ['Network Technician', 'IT Support', 'System Administrator Junior', 'NOC Staff'],
                'sertifikasi_kompetensi' => ['Junior Network Administrator', 'Teknisi Fiber Optic Dasar'],
                'fasilitas' => ['Lab jaringan', 'Rack server praktik', 'Perangkat router dan switch enterprise'],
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
