<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SchoolClassStudentSeeder extends Seeder
{
    private const PASSWORD_SISWA = 'Siswa@123';

    private const SISWA_DATA = [
        // Kelas VII (10 siswa)
        ['no' => 1, 'nama' => 'ABRAHAM SANJAYA SUGANDI', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 2, 'nama' => 'ADRIAN DIKHA FERDIANSYAH', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 3, 'nama' => 'APRI ALIANTA', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 4, 'nama' => 'APRILYA TRI NATASYA', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 5, 'nama' => 'DEWI SARTIKA ZEBUA', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 6, 'nama' => 'EGGI EDRIAN RAMADANI', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 7, 'nama' => 'MELSA ARIKA PUTRI', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 8, 'nama' => 'MUHAMMAD ALIF HAMDANI', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 9, 'nama' => 'RAFA ABDUL AZIZ', 'kelas' => 'VII', 'tingkat' => 1],
        ['no' => 10, 'nama' => 'RAGIL KELANA', 'kelas' => 'VII', 'tingkat' => 1],

        // Kelas VIII (23 siswa)
        ['no' => 11, 'nama' => 'ANGGELIA PURBA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 12, 'nama' => 'AZZALEA FAEZA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 13, 'nama' => 'DAFFA ALFAYRUZ', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 14, 'nama' => 'DAFFA NADZIFUL HASHIF', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 15, 'nama' => 'DIKI OKTAVIAN', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 16, 'nama' => 'ILSAN AFTRIWINDA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 17, 'nama' => 'MUHAMMAD IKMALUDDIN', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 18, 'nama' => 'MUHAMMAD KHAIRIL', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 19, 'nama' => 'MUHAMMAD RIDHO SYAHPUTRA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 20, 'nama' => 'NAILA MUAZARA SHAKI', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 21, 'nama' => 'NAYLA ARISA WITRIANI', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 22, 'nama' => 'NUHA LATISYA SYAFIA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 23, 'nama' => 'RAHMATUL IRFAN', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 24, 'nama' => 'RANIA HAFIZA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 25, 'nama' => 'RESTU AUZURA PUTRA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 26, 'nama' => 'RIZKY ARDIANSYAH', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 27, 'nama' => 'TRISTIN HULU', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 28, 'nama' => 'NWOVAL AL-ZIQRI', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 29, 'nama' => 'SUDIRMAN JAYAHULU', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 30, 'nama' => 'SITI NURHALIMAH', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 31, 'nama' => 'AIRADATUL ADAWIYAH', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 32, 'nama' => 'AIDA ANNISA', 'kelas' => 'VIII', 'tingkat' => 2],
        ['no' => 33, 'nama' => 'AZIZAH AMELIA PUTRI', 'kelas' => 'VIII', 'tingkat' => 2],

        // Kelas IX (16 siswa)
        ['no' => 34, 'nama' => 'ABID DANISH AL GHIFARY', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 35, 'nama' => 'ANGGELA RISKIKA', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 36, 'nama' => 'ARIANZA NURHAFISH', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 37, 'nama' => 'FHATTAND REFVIANDY', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 38, 'nama' => 'JULYAN ANDIKA SAPUTRA', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 39, 'nama' => 'MERLIN SINTA ZEBUA', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 40, 'nama' => 'MUHAMAD FAZIL', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 41, 'nama' => 'MUTIARA ISLAMI', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 42, 'nama' => 'NAUFAL DZAKWAN', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 43, 'nama' => 'NAYA OKTAVIYANI', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 44, 'nama' => 'RAFA DANISH ADRIANI', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 45, 'nama' => 'RANGGA ALNOFENDRI', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 46, 'nama' => 'SERLI SELAMITA', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 47, 'nama' => 'YUSUF RIZKY DUMAROH', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 48, 'nama' => 'ZAILA FATHINAH UZMA', 'kelas' => 'IX', 'tingkat' => 3],
        ['no' => 49, 'nama' => 'AUREL RIZKIA BILQIS', 'kelas' => 'IX', 'tingkat' => 3],
    ];

    public function run(): void
    {
        $siswaRoleId = DB::table('roles')->where('slug', 'siswa')->value('id');
        if (! $siswaRoleId) {
            return;
        }

        $tahunAjaran = '2025/2026';
        $semesterAktif = 'ganjil';

        $jurusan = DB::table('jurusans')->orderBy('id')->first();
        $subJurusan = $jurusan
            ? DB::table('sub_jurusans')->where('jurusan_id', $jurusan->id)->orderBy('id')->first()
            : null;

        $waliMap = [
            1 => Teacher::query()->where('nig', 'NIG0014')->value('id'), // Tarmizi, S.IP. (Wali Kelas VII)
            2 => Teacher::query()->where('nig', 'NIG0011')->value('id'), // Robiyanti, S.Pd. (Wali Kelas VIII)
            3 => Teacher::query()->where('nig', 'NIG0013')->value('id'), // Ronian, S.Pd.I. (Wali Kelas IX)
        ];

        $kelasMap = [];
        $siswaAccounts = [];
        $passwordHash = bcrypt(self::PASSWORD_SISWA);

        DB::transaction(function () use ($jurusan, $subJurusan, $waliMap, $siswaRoleId, $tahunAjaran, $semesterAktif, $passwordHash, &$kelasMap, &$siswaAccounts) {
            foreach ([1 => 'Kelas VII', 2 => 'Kelas VIII', 3 => 'Kelas IX'] as $tingkat => $namaKelas) {
                $kelasMap[$tingkat] = SchoolClass::query()->updateOrCreate(
                    ['nama' => $namaKelas],
                    [
                        'tingkat' => $tingkat,
                        'semester' => $semesterAktif,
                        'tahun_ajaran' => $tahunAjaran,
                        'jurusan_id' => $jurusan?->id,
                        'sub_jurusan_id' => $subJurusan?->id,
                        'wali_kelas_id' => $waliMap[$tingkat] ?? null,
                    ]
                );
            }

            $absenPerKelas = [1 => 0, 2 => 0, 3 => 0];

            foreach (self::SISWA_DATA as $item) {
                $tingkat = $item['tingkat'];
                $kelas = $kelasMap[$tingkat];
                $absenPerKelas[$tingkat]++;

                $urutGlobal = str_pad((string) $item['no'], 2, '0', STR_PAD_LEFT);
                $nis = 'NIS'.str_pad((string) $item['no'], 4, '0', STR_PAD_LEFT);
                $email = "siswa.{$urutGlobal}@smpn3sungaimandau.sch.id";

                $userId = DB::table('users')->where('nomor_induk', $nis)->value('id')
                    ?? DB::table('users')->where('email', $email)->value('id');

                if ($userId) {
                    DB::table('users')->where('id', $userId)->update([
                        'email' => $email,
                        'name' => $item['nama'],
                        'role_id' => $siswaRoleId,
                        'nomor_induk' => $nis,
                        'no_hp' => '0812'.str_pad((string) (200000 + $item['no']), 8, '0', STR_PAD_LEFT),
                        'alamat' => 'Kec. Sungai Mandau, Kab. Siak',
                        'is_active' => true,
                        'updated_at' => now(),
                    ]);
                } else {
                    $userId = DB::table('users')->insertGetId([
                        'email' => $email,
                        'name' => $item['nama'],
                        'role_id' => $siswaRoleId,
                        'nomor_induk' => $nis,
                        'no_hp' => '0812'.str_pad((string) (200000 + $item['no']), 8, '0', STR_PAD_LEFT),
                        'alamat' => 'Kec. Sungai Mandau, Kab. Siak',
                        'is_active' => true,
                        'password' => $passwordHash,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $studentId = DB::table('students')->where('user_id', $userId)->value('id');
                if ($studentId) {
                    DB::table('students')->where('id', $studentId)->update([
                        'nis' => $nis,
                        'tempat_lahir' => 'Siak',
                        'tanggal_lahir' => $this->tanggalLahirDummy($tingkat, $item['no']),
                        'no_hp_orang_tua' => '0813'.str_pad((string) (300000 + $item['no']), 8, '0', STR_PAD_LEFT),
                        'jurusan_id' => $jurusan?->id,
                        'sub_jurusan_id' => $subJurusan?->id,
                        'school_class_id' => $kelas->id,
                        'updated_at' => now(),
                    ]);
                } else {
                    $studentId = DB::table('students')->insertGetId([
                        'user_id' => $userId,
                        'nis' => $nis,
                        'tempat_lahir' => 'Siak',
                        'tanggal_lahir' => $this->tanggalLahirDummy($tingkat, $item['no']),
                        'no_hp_orang_tua' => '0813'.str_pad((string) (300000 + $item['no']), 8, '0', STR_PAD_LEFT),
                        'jurusan_id' => $jurusan?->id,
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
                    'jurusan' => $jurusan?->nama ?? 'Program Reguler',
                    'kelas' => $kelas->nama,
                    'nis' => $nis,
                    'nama' => $item['nama'],
                    'email' => $email,
                    'password' => self::PASSWORD_SISWA,
                    'nomor_absensi' => $absenPerKelas[$tingkat],
                ];
            }
        });

        $this->exportAkunSiswa($siswaAccounts, $tahunAjaran, $semesterAktif);
    }

    private function tanggalLahirDummy(int $tingkat, int $urut): string
    {
        $baseYear = match ($tingkat) {
            1 => 2013,
            2 => 2012,
            3 => 2011,
            default => 2013,
        };

        $month = (($urut - 1) % 12) + 1;
        $day = (($urut - 1) % 27) + 1;

        return sprintf('%d-%02d-%02d', $baseYear, $month, $day);
    }

    private function exportAkunSiswa(array $siswaAccounts, string $tahunAjaran, string $semesterAktif): void
    {
        $csvLines = ['"Program","Kelas","NIS","Nama","Email","Password","Nomor Absensi"'];

        foreach ($siswaAccounts as $row) {
            $csvLines[] = sprintf(
                '"%s","%s","%s","%s","%s","%s","%s"',
                str_replace('"', '""', $row['jurusan']),
                str_replace('"', '""', $row['kelas']),
                $row['nis'],
                str_replace('"', '""', $row['nama']),
                $row['email'],
                $row['password'],
                $row['nomor_absensi']
            );
        }

        File::put(base_path('akunsiswa.csv'), implode(PHP_EOL, $csvLines).PHP_EOL);

        $mdLines = [
            '# Ringkasan Akun Siswa SMP Negeri 3 Sungai Mandau',
            '',
            '- Tahun Ajaran: `'.$tahunAjaran.'`',
            '- Semester Aktif: `'.ucfirst($semesterAktif).'`',
            '- Total Kelas: `3` (`Kelas VII`, `Kelas VIII`, `Kelas IX`)',
            '- Total Siswa: `'.count($siswaAccounts).'`',
            '- Password Default Siswa: `'.self::PASSWORD_SISWA.'`',
            '- Daftar lengkap akun tersimpan di `akunsiswa.csv`',
        ];

        File::put(base_path('akunsiswa.md'), implode(PHP_EOL, $mdLines).PHP_EOL);
    }
}
