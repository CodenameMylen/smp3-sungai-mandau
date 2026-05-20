<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SchoolClassStudentSeeder extends Seeder
{
    private const KELAS_PARALEL_PER_TINGKAT = 2;

    private const SISWA_PER_KELAS = 48;

    private const PASSWORD_SISWA = 'Siswa@123';

    public function run(): void
    {
        $siswaRoleId = DB::table('roles')->where('slug', 'siswa')->value('id');
        if (! $siswaRoleId) {
            return;
        }

        $tahunAjaran = $this->resolveTahunAjaran();
        $semesterAktif = 'ganjil';

        $jurusans = DB::table('jurusans')
            ->orderByRaw('CAST(kode as UNSIGNED)')
            ->get();

        $siswaAccounts = [];
        $ringkasanJurusan = [];
        $passwordHash = bcrypt(self::PASSWORD_SISWA);

        DB::transaction(function () use ($jurusans, $siswaRoleId, $tahunAjaran, $semesterAktif, $passwordHash, &$siswaAccounts, &$ringkasanJurusan) {
            foreach ($jurusans as $jurusan) {
                $kodeJurusanPadded = str_pad((string) $jurusan->kode, 2, '0', STR_PAD_LEFT);
                $aliasKelas = $this->kodeSingkatJurusan((string) $jurusan->kode);

                $subJurusans = DB::table('sub_jurusans')
                    ->where('jurusan_id', $jurusan->id)
                    ->orderBy('id')
                    ->get();

                $teachers = Teacher::query()
                    ->where('jurusan_id', $jurusan->id)
                    ->orderBy('id')
                    ->get(['id']);

                $jumlahKelas = 0;
                $jumlahSiswa = 0;

                for ($tingkat = 1; $tingkat <= 3; $tingkat++) {
                    for ($paralelIndex = 0; $paralelIndex < self::KELAS_PARALEL_PER_TINGKAT; $paralelIndex++) {
                        $paralel = chr(65 + $paralelIndex);
                        $namaKelas = sprintf(
                            '%s %s %s',
                            $this->labelTingkat($tingkat),
                            $aliasKelas,
                            $paralel
                        );

                        $waliIndex = (($tingkat - 1) * self::KELAS_PARALEL_PER_TINGKAT) + $paralelIndex;
                        $waliKelasId = $teachers->isNotEmpty() ? $teachers[$waliIndex % $teachers->count()]->id : null;

                        $kelas = SchoolClass::query()->updateOrCreate(
                            ['nama' => $namaKelas],
                            [
                                'tingkat' => $tingkat,
                                'semester' => $semesterAktif,
                                'tahun_ajaran' => $tahunAjaran,
                                'jurusan_id' => $jurusan->id,
                                'sub_jurusan_id' => $subJurusans->first()?->id,
                                'wali_kelas_id' => $waliKelasId,
                            ]
                        );

                        $jumlahKelas++;

                        for ($nomor = 1; $nomor <= self::SISWA_PER_KELAS; $nomor++) {
                            $urut = str_pad((string) $nomor, 2, '0', STR_PAD_LEFT);
                            $kelasKode = $tingkat.$paralel;
                            $email = "siswa.{$kodeJurusanPadded}.{$kelasKode}.{$urut}@smkadiwiyata.sch.id";
                            $nis = "NIS{$kodeJurusanPadded}{$tingkat}{$paralel}{$urut}";

                            $realName = $this->namaSiswaReal($namaKelas, $nomor);

                            // Ambil atau buat User dengan query cepat
                            $userId = DB::table('users')->where('email', $email)->value('id');
                            if ($userId) {
                                DB::table('users')->where('id', $userId)->update([
                                    'name' => $realName,
                                    'role_id' => $siswaRoleId,
                                    'nomor_induk' => $nis,
                                    'no_hp' => '0812'.str_pad((string) ((int) $kodeJurusanPadded * 100000 + $tingkat * 1000 + $nomor), 8, '0', STR_PAD_LEFT),
                                    'alamat' => "Alamat Siswa {$jurusan->nama}",
                                    'is_active' => true,
                                ]);
                            } else {
                                $userId = DB::table('users')->insertGetId([
                                    'email' => $email,
                                    'name' => $realName,
                                    'role_id' => $siswaRoleId,
                                    'nomor_induk' => $nis,
                                    'no_hp' => '0812'.str_pad((string) ((int) $kodeJurusanPadded * 100000 + $tingkat * 1000 + $nomor), 8, '0', STR_PAD_LEFT),
                                    'alamat' => "Alamat Siswa {$jurusan->nama}",
                                    'is_active' => true,
                                    'password' => $passwordHash,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }

                            $subJurusan = $subJurusans->isNotEmpty()
                                ? $subJurusans[($nomor - 1) % $subJurusans->count()]
                                : null;

                            $studentId = DB::table('students')->where('user_id', $userId)->value('id');
                            if ($studentId) {
                                DB::table('students')->where('id', $studentId)->update([
                                    'nis' => $nis,
                                    'tempat_lahir' => 'Pekanbaru',
                                    'tanggal_lahir' => $this->tanggalLahirDummy($tingkat, $nomor),
                                    'no_hp_orang_tua' => '0813'.str_pad((string) ((int) $kodeJurusanPadded * 100000 + $tingkat * 1000 + $nomor), 8, '0', STR_PAD_LEFT),
                                    'jurusan_id' => $jurusan->id,
                                    'sub_jurusan_id' => $subJurusan?->id,
                                    'school_class_id' => $kelas->id,
                                    'updated_at' => now(),
                                ]);
                            } else {
                                $studentId = DB::table('students')->insertGetId([
                                    'user_id' => $userId,
                                    'nis' => $nis,
                                    'tempat_lahir' => 'Pekanbaru',
                                    'tanggal_lahir' => $this->tanggalLahirDummy($tingkat, $nomor),
                                    'no_hp_orang_tua' => '0813'.str_pad((string) ((int) $kodeJurusanPadded * 100000 + $tingkat * 1000 + $nomor), 8, '0', STR_PAD_LEFT),
                                    'jurusan_id' => $jurusan->id,
                                    'sub_jurusan_id' => $subJurusan?->id,
                                    'school_class_id' => $kelas->id,
                                    'created_at' => now(),
                                    'updated_at' => now(),
                                ]);
                            }

                            DB::table('class_students')->updateOrInsert(
                                [
                                    'school_class_id' => $kelas->id,
                                    'student_id' => $studentId,
                                ],
                                [
                                    'updated_at' => now(),
                                    'created_at' => now(),
                                ]
                            );

                            $siswaAccounts[] = [
                                'jurusan' => $jurusan->nama,
                                'kelas' => $namaKelas,
                                'nis' => $nis,
                                'nama' => $realName,
                                'email' => $email,
                                'password' => self::PASSWORD_SISWA,
                                'nomor_absensi' => $nomor,
                            ];

                            $jumlahSiswa++;
                        }
                    }
                }

                $ringkasanJurusan[] = [
                    'jurusan' => $jurusan->nama,
                    'kelas' => $jumlahKelas,
                    'siswa' => $jumlahSiswa,
                ];
            }
        });

        $this->exportAkunGuru();
        $this->exportAkunSiswa($siswaAccounts, $ringkasanJurusan, $tahunAjaran, $semesterAktif);
    }

    private function resolveTahunAjaran(): string
    {
        $tahun = (int) now()->format('Y');
        $bulan = (int) now()->format('n');
        $mulai = $bulan >= 7 ? $tahun : $tahun - 1;
        $selesai = $mulai + 1;

        return $mulai.'/'.$selesai;
    }

    private function labelTingkat(int $tingkat): string
    {
        return match ($tingkat) {
            1 => 'X',
            2 => 'XI',
            3 => 'XII',
            default => (string) $tingkat,
        };
    }

    private function kodeSingkatJurusan(string $kode): string
    {
        return match ($kode) {
            '1' => 'TKP',
            '2' => 'DPIB',
            '3' => 'TPM',
            '4' => 'OTO',
            '5' => 'TPL',
            '6' => 'ELKA',
            '7' => 'KA',
            '8' => 'TKI',
            '9' => 'KTL',
            '10' => 'GEO',
            '11' => 'PPLG',
            '12' => 'TJKT',
            default => 'J'.str_pad($kode, 2, '0', STR_PAD_LEFT),
        };
    }

    private function tanggalLahirDummy(int $tingkat, int $urut): string
    {
        $baseYear = match ($tingkat) {
            1 => 2009,
            2 => 2008,
            3 => 2007,
            default => 2009,
        };

        $month = (($urut - 1) % 12) + 1;
        $day = (($urut - 1) % 27) + 1;

        return sprintf('%d-%02d-%02d', $baseYear, $month, $day);
    }

     private function exportAkunGuru(): void
    {
        $guruRows = DB::table('teachers')
            ->join('users', 'users.id', '=', 'teachers.user_id')
            ->leftJoin('jurusans', 'jurusans.id', '=', 'teachers.jurusan_id')
            ->where('users.email', 'like', 'guru.__.__@smkadiwiyata.sch.id')
            ->select(
                'jurusans.kode as jurusan_kode',
                'jurusans.nama as jurusan_nama',
                'teachers.nig as nig',
                'users.name as nama',
                'users.email as email'
            )
            ->orderByRaw('CAST(jurusans.kode as UNSIGNED)')
            ->orderBy('users.email')
            ->get();

        $lines = [
            '# Akun Guru SMK Adiwiyata',
            '',
            '- Password akun guru unik per akun',
            '- Pola password: `Guru#{kode_jurusan_2digit}{urutan_2digit}!`',
            '- Format email: `guru.{kode_jurusan_2digit}.{urutan_2digit}@smkadiwiyata.sch.id`',
            '',
        ];

        $currentJurusan = null;
        foreach ($guruRows as $row) {
            $judulJurusan = $row->jurusan_kode.'. '.$row->jurusan_nama;
            if ($currentJurusan !== $judulJurusan) {
                if ($currentJurusan !== null) {
                    $lines[] = '';
                }
                $currentJurusan = $judulJurusan;
                $lines[] = '## '.$judulJurusan;
                $lines[] = '';
                $lines[] = '| NIG | Nama | Email | Password |';
                $lines[] = '| --- | --- | --- | --- |';
            }

            $lines[] = '| `'.$row->nig.'` | '.$row->nama.' | `'.$row->email.'` | `'.$this->passwordGuruByEmail((string) $row->email).'` |';
        }

        $dir = base_path('data.md');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }
        try {
            File::put($dir . '/akunguru.md', implode(PHP_EOL, $lines).PHP_EOL);
            File::put(base_path('akunguru.md'), implode(PHP_EOL, $lines).PHP_EOL);
        } catch (\Throwable $e) {
            $this->command->warn('Peringatan: Gagal menulis berkas akunguru.md karena sedang terkunci atau digunakan program lain: ' . $e->getMessage());
        }
    }

    private function passwordGuruByEmail(string $email): string
    {
        if (preg_match('/^guru\.(\d{2})\.(\d{2})@smkadiwiyata\.sch\.id$/', $email, $matches) !== 1) {
            return '-';
        }

        return 'Guru#'.$matches[1].$matches[2].'!';
    }

    private function exportAkunSiswa(array $siswaAccounts, array $ringkasanJurusan, string $tahunAjaran, string $semesterAktif): void
    {
        $summaryLines = [
            '# Akun Siswa SMK Adiwiyata',
            '',
            '- Password default semua akun siswa: `'.self::PASSWORD_SISWA.'`',
            '- Tahun ajaran: `'.$tahunAjaran.'`',
            '- Semester aktif kelas: `'.$semesterAktif.'`',
            '- Kelas per jurusan: `6` (X A, X B, XI A, XI B, XII A, XII B)',
            '- Siswa per kelas: `'.self::SISWA_PER_KELAS.'`',
            '- Total siswa dummy: `'.count($siswaAccounts).'`',
            '',
            '## Ringkasan Per Jurusan',
            '',
            '| Jurusan | Jumlah Kelas | Jumlah Siswa |',
            '| --- | ---: | ---: |',
        ];

        foreach ($ringkasanJurusan as $item) {
            $summaryLines[] = '| '.$item['jurusan'].' | '.$item['kelas'].' | '.$item['siswa'].' |';
        }

        $summaryLines[] = '';
        $summaryLines[] = '## File Daftar Lengkap';
        $summaryLines[] = '';
        $summaryLines[] = '- Daftar lengkap akun siswa ada di file `akunsiswa.csv` (kolom: jurusan, kelas, nis, nama, email, password, nomor_absensi).';
        $summaryLines[] = '';

        $dir = base_path('data.md');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        try {
            File::put($dir . '/akunsiswa.md', implode(PHP_EOL, $summaryLines).PHP_EOL);
            File::put(base_path('akunsiswa.md'), implode(PHP_EOL, $summaryLines).PHP_EOL);
        } catch (\Throwable $e) {
            $this->command->warn('Peringatan: Gagal menulis berkas akunsiswa.md karena sedang terkunci atau digunakan program lain: ' . $e->getMessage());
        }

        $csvLines = ['jurusan,kelas,nis,nama,email,password,nomor_absensi'];
        foreach ($siswaAccounts as $row) {
            $csvLines[] = $this->csvRow([
                $row['jurusan'],
                $row['kelas'],
                $row['nis'],
                $row['nama'],
                $row['email'],
                $row['password'],
                (string)$row['nomor_absensi'],
            ]);
        }

        try {
            File::put($dir . '/akunsiswa.csv', implode(PHP_EOL, $csvLines).PHP_EOL);
            File::put(base_path('akunsiswa.csv'), implode(PHP_EOL, $csvLines).PHP_EOL);
        } catch (\Throwable $e) {
            $this->command->warn('Peringatan: Gagal menulis berkas akunsiswa.csv karena sedang terkunci atau digunakan program lain (seperti Excel): ' . $e->getMessage());
        }
    }

    private function csvRow(array $values): string
    {
        $escaped = array_map(static function (string $value): string {
            return '"'.str_replace('"', '""', $value).'"';
        }, $values);

        return implode(',', $escaped);
    }

    private function namaSiswaReal(string $namaKelas, int $nomor): string
    {
        // Odd numbers: Male, Even numbers: Female
        $firstNamesMale = [
            'Muhammad', 'Ahmad', 'Aditya', 'Dimas', 'Fajar', 'Rian', 'Eko', 'Bambang', 'Dani', 'Andi', 
            'Yusuf', 'Akbar', 'Deni', 'Ari', 'Agus', 'Joko', 'Wahyu', 'Rudi', 'Arif', 'Ilham', 
            'Farhan', 'Kevin', 'Aldi', 'Arya', 'Gilang', 'Reza', 'Ridwan', 'Bagus', 'Bayu', 'Teguh', 
            'Dwi', 'Tri', 'Eka', 'Agung', 'Hendra', 'Guntur', 'Rizky', 'Slamet', 'Anton', 'Budi',
            'Joko', 'Susilo', 'Hendri', 'Indra', 'Diki', 'Dodi', 'Toni', 'Heru', 'Wawan', 'Surya',
            'Rafi', 'Daffa', 'Bintang', 'Satria', 'Fahri', 'Zaki', 'Hafiz', 'Taufik', 'Irfan',
            'Faisal', 'Rahmat', 'Hidayat', 'Lukman', 'Rangga', 'Galih', 'Danang', 'Yudi', 'Roni',
            'Sony', 'Herman', 'Yanto', 'Joni', 'Cecep', 'Dadang', 'Endang', 'Ginanjar', 'Gunawan'
        ];
        
        $firstNamesFemale = [
            'Siti', 'Dewi', 'Larasati', 'Mega', 'Tri', 'Fitri', 'Anisa', 'Dian', 'Indah', 'Wulandari', 
            'Putri', 'Ayu', 'Sari', 'Rina', 'Evi', 'Maya', 'Yanti', 'Sri', 'Kartika', 'Lestari', 
            'Amanda', 'Chelsea', 'Jessica', 'Nayla', 'Bella', 'Dinda', 'Zahra', 'Fatimah', 'Aisyah', 
            'Nur', 'Utami', 'Amalia', 'Rahmawati', 'Permata', 'Intan', 'Olivia', 'Shofia', 'Rini',
            'Novi', 'Nita', 'Anggraini', 'Ria', 'Ratna', 'Lia', 'Ririn', 'Desi', 'Yuni', 'Tari',
            'Melati', 'Mawar', 'Alya', 'Tiara', 'Safira', 'Nabila', 'Sabrina', 'Vina', 'Eka',
            'Hana', 'Karin', 'Lidya', 'Neneng', 'Ratnasari', 'Suci', 'Widi', 'Yuliana', 'Yulia'
        ];
        
        $lastNames = [
            'Pratama', 'Rahmawati', 'Santoso', 'Indah', 'Wijaya', 'Wulandari', 'Ramadhan', 'Hidayat', 
            'Lestari', 'Saputra', 'Nugroho', 'Utami', 'Wibowo', 'Prasetyo', 'Setiawan', 'Cahyono', 
            'Kusuma', 'Maulana', 'Kurniawan', 'Gunawan', 'Susanto', 'Hermawan', 'Subagyo', 'Sulistyo', 
            'Sudarsono', 'Wahyudi', 'Wiguna', 'Dirga', 'Kamil', 'Kahfi', 'Pradana', 'Amiruddin', 
            'Ramdani', 'Siregar', 'Nasution', 'Harahap', 'Lubis', 'Ginting', 'Sinaga', 'Simanjuntak', 
            'Situmorang', 'Hutagalung', 'Pohan', 'Tanjung', 'Gumilang', 'Budiman', 'Yaseer', 'Rahayu',
            'Sitorus', 'Manurung', 'Hasibuan', 'Tambunan', 'Pane', 'Batubara', 'Rambe', 'Pulungan',
            'Sitepu', 'Firmansyah', 'Hidayatullah', 'Syahputra', 'Bachtiar', 'Kuswanto', 'Hadi'
        ];

        $isMale = ($nomor % 2 !== 0);
        $firstList = $isMale ? $firstNamesMale : $firstNamesFemale;

        $hash = crc32($namaKelas . '-' . $nomor);
        
        $firstIdx = abs($hash) % count($firstList);
        $lastIdx = abs($hash + $nomor * 17) % count($lastNames);

        $firstName = $firstList[$firstIdx];
        $lastName = $lastNames[$lastIdx];

        if (strcasecmp($firstName, $lastName) === 0) {
            $lastName = $lastNames[($lastIdx + 1) % count($lastNames)];
        }

        return $firstName . ' ' . $lastName;
    }
}
