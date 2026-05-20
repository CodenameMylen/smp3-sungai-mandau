<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GuruAccountSeeder extends Seeder
{
    private const JUMLAH_AKUN_PER_JURUSAN = 10;

    public function run(): void
    {
        $guruRoleId = DB::table('roles')->where('slug', 'guru')->value('id');
        if (! $guruRoleId) {
            return;
        }

        $jurusans = DB::table('jurusans')
            ->orderByRaw('CAST(kode as UNSIGNED)')
            ->get();

        foreach ($jurusans as $jurusan) {
            $subJurusans = DB::table('sub_jurusans')
                ->where('jurusan_id', $jurusan->id)
                ->orderBy('id')
                ->get();

            $kodeJurusanPadded = str_pad((string) $jurusan->kode, 2, '0', STR_PAD_LEFT);

            for ($i = 1; $i <= self::JUMLAH_AKUN_PER_JURUSAN; $i++) {
                $urutanPadded = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
                $email = "guru.{$kodeJurusanPadded}.{$urutanPadded}@smkadiwiyata.sch.id";
                $nig = "NIG{$kodeJurusanPadded}{$urutanPadded}";
                $nip = sprintf('1989%02d%02d%08d', (int) $kodeJurusanPadded, $i, ((int) $kodeJurusanPadded * 100) + $i);
                $password = $this->passwordForGuru($kodeJurusanPadded, $urutanPadded);

                $realName = $this->namaGuruReal($jurusan->nama, $i);
                $user = User::query()->where('email', $email)->first();
                if ($user) {
                    $user->update([
                        'name' => $realName,
                        'role_id' => $guruRoleId,
                        'nomor_induk' => $nig,
                        'no_hp' => '0813'.str_pad((string) (((int) $kodeJurusanPadded * 1000) + $i), 8, '0', STR_PAD_LEFT),
                        'alamat' => "Alamat Guru {$jurusan->nama}",
                        'is_active' => true,
                    ]);
                } else {
                    $user = User::query()->create([
                        'email' => $email,
                        'name' => $realName,
                        'role_id' => $guruRoleId,
                        'nomor_induk' => $nig,
                        'no_hp' => '0813'.str_pad((string) (((int) $kodeJurusanPadded * 1000) + $i), 8, '0', STR_PAD_LEFT),
                        'alamat' => "Alamat Guru {$jurusan->nama}",
                        'is_active' => true,
                        'password' => $password,
                    ]);
                }

                $subJurusan = $subJurusans->isNotEmpty()
                    ? $subJurusans[($i - 1) % $subJurusans->count()]
                    : null;

                Teacher::query()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'nig' => $nig,
                        'nip' => $nip,
                        'jurusan_id' => $jurusan->id,
                        'sub_jurusan_id' => $subJurusan?->id,
                        'keahlian_jurusan' => $subJurusan?->nama ?? $jurusan->nama,
                    ]
                );
            }
        }

        $this->exportAkunGuru();
    }

    private function passwordForGuru(string $kodeJurusanPadded, string $urutanPadded): string
    {
        return "Guru#{$kodeJurusanPadded}{$urutanPadded}!";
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

            if (preg_match('/^guru\.(\d{2})\.(\d{2})@smkadiwiyata\.sch\.id$/', (string) $row->email, $matches) !== 1) {
                continue;
            }

            $password = $this->passwordForGuru($matches[1], $matches[2]);
            $lines[] = '| `'.$row->nig.'` | '.$row->nama.' | `'.$row->email.'` | `'.$password.'` |';
        }

        File::put(base_path('akunguru.md'), implode(PHP_EOL, $lines).PHP_EOL);
    }

    private function namaGuruReal(string $jurusanNama, int $i): string
    {
        $firstNamesMale = [
            'Muhammad', 'Ahmad', 'Aditya', 'Dimas', 'Fajar', 'Rian', 'Eko', 'Bambang', 'Dani', 'Andi', 
            'Yusuf', 'Akbar', 'Deni', 'Ari', 'Agus', 'Joko', 'Wahyu', 'Rudi', 'Arif', 'Ilham', 
            'Farhan', 'Kevin', 'Aldi', 'Arya', 'Gilang', 'Reza', 'Ridwan', 'Bagus', 'Bayu', 'Teguh', 
            'Dwi', 'Tri', 'Eka', 'Agung', 'Hendra', 'Guntur', 'Rizky', 'Deni', 'Slamet', 'Anton',
            'Budi', 'Haryono', 'Mulyono', 'Sapto', 'Supriadi', 'Sutrisno', 'Triyono', 'Gunawan'
        ];
        
        $firstNamesFemale = [
            'Siti', 'Dewi', 'Larasati', 'Mega', 'Tri', 'Fitri', 'Anisa', 'Dian', 'Indah', 'Wulandari', 
            'Putri', 'Ayu', 'Sari', 'Rina', 'Evi', 'Maya', 'Yanti', 'Sri', 'Kartika', 'Lestari', 
            'Amanda', 'Chelsea', 'Jessica', 'Nayla', 'Bella', 'Dinda', 'Zahra', 'Fatimah', 'Aisyah', 
            'Nur', 'Utami', 'Amalia', 'Rahmawati', 'Indah', 'Permata', 'Intan', 'Chelsea', 'Olivia', 
            'Shofia', 'Retno', 'Hartati', 'Sulastri', 'Endang', 'Wahyuningsih', 'Ningsih', 'Puspita'
        ];
        
        $lastNames = [
            'Pratama', 'Rahmawati', 'Santoso', 'Indah', 'Wijaya', 'Wulandari', 'Ramadhan', 'Hidayat', 
            'Lestari', 'Saputra', 'Nugroho', 'Utami', 'Wibowo', 'Prasetyo', 'Setiawan', 'Cahyono', 
            'Kusuma', 'Maulana', 'Kurniawan', 'Gunawan', 'Susanto', 'Hermawan', 'Subagyo', 'Sulistyo', 
            'Sudarsono', 'Wahyudi', 'Wiguna', 'Dirga', 'Kamil', 'Kahfi', 'Pradana', 'Amiruddin', 
            'Ramdani', 'Siregar', 'Nasution', 'Harahap', 'Lubis', 'Ginting', 'Sinaga', 'Simanjuntak', 
            'Situmorang', 'Hutagalung', 'Pohan', 'Tanjung', 'Gumilang', 'Budiman', 'Rahayu', 'Saraswati'
        ];

        $isMale = ($i % 2 !== 0);
        $firstList = $isMale ? $firstNamesMale : $firstNamesFemale;

        $hash = crc32($jurusanNama . '-teacher-' . $i);
        
        $firstIdx = abs($hash) % count($firstList);
        $lastIdx = abs($hash + $i * 13) % count($lastNames);

        $firstName = $firstList[$firstIdx];
        $lastName = $lastNames[$lastIdx];

        if (strcasecmp($firstName, $lastName) === 0) {
            $lastName = $lastNames[($lastIdx + 1) % count($lastNames)];
        }

        return $firstName . ' ' . $lastName;
    }
}
