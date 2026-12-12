<?php

namespace Database\Seeders;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class GuruAccountSeeder extends Seeder
{
    public const STRUKTUR_PERSONNEL = [
        [
            'nig' => 'NIG0001',
            'name' => 'Hasmita, S.Pd.',
            'nip' => '197603292002122004',
            'jabatan' => 'Kepala Sekolah',
            'keahlian' => 'Kepala Sekolah / Manajemen Pendidikan',
            'urutan' => 1,
        ],
        [
            'nig' => 'NIG0002',
            'name' => 'Sri Wahyuni, S.Pd.I.',
            'nip' => '198210082022212015',
            'jabatan' => 'Wakil Kepala Sekolah Bidang Kurikulum',
            'keahlian' => 'Kurikulum & Pendidikan Agama Islam',
            'urutan' => 2,
        ],
        [
            'nig' => 'NIG0003',
            'name' => 'Linda Herawati, S.Hum.',
            'nip' => '199010232022212015',
            'jabatan' => 'Wakil Kepala Sekolah Bidang Kesiswaan',
            'keahlian' => 'Kesiswaan & Humaniora',
            'urutan' => 3,
        ],
        [
            'nig' => 'NIG0004',
            'name' => 'Fitri Novianti, S.Pd.',
            'nip' => '199407262023212033',
            'jabatan' => 'Wakil Kepala Sekolah Bidang Sarpras',
            'keahlian' => 'Sarana Prasarana & Pendidikan',
            'urutan' => 4,
        ],
        [
            'nig' => 'NIG0005',
            'name' => 'Zulfan Hadi',
            'nip' => null,
            'jabatan' => 'Komite Sekolah',
            'keahlian' => 'Komite Sekolah',
            'urutan' => 5,
        ],
        [
            'nig' => 'NIG0006',
            'name' => 'Benny Alfitri, S.Pd.',
            'nip' => '198008132022211006',
            'jabatan' => 'Kepala Laboratorium',
            'keahlian' => 'Laboratorium & IPA',
            'urutan' => 6,
        ],
        [
            'nig' => 'NIG0007',
            'name' => 'Tik Bariah, A.Md.',
            'nip' => '197308102012122002',
            'jabatan' => 'Administrasi Kesiswaan',
            'keahlian' => 'Administrasi Kesiswaan',
            'urutan' => 7,
        ],
        [
            'nig' => 'NIG0008',
            'name' => 'Wan Reni Safitri',
            'nip' => null,
            'jabatan' => 'Tata Usaha',
            'keahlian' => 'Tata Usaha Sekolah',
            'urutan' => 8,
        ],
        [
            'nig' => 'NIG0009',
            'name' => 'Tugiman',
            'nip' => '196808142025211024',
            'jabatan' => 'Operator Layanan Operasional',
            'keahlian' => 'Operator Layanan Operasional',
            'urutan' => 9,
        ],
        [
            'nig' => 'NIG0010',
            'name' => 'Emil Salim',
            'nip' => '198901172025211091',
            'jabatan' => 'Operator Layanan Operasional',
            'keahlian' => 'Operator Layanan Operasional',
            'urutan' => 10,
        ],
        [
            'nig' => 'NIG0011',
            'name' => 'Robiyanti, S.Pd.',
            'nip' => '198610242025212104',
            'jabatan' => 'Pembina OSIS & Wali Kelas VIII',
            'keahlian' => 'Pembina OSIS & Wali Kelas VIII',
            'urutan' => 11,
        ],
        [
            'nig' => 'NIG0012',
            'name' => 'Desi Armayani, S.Pd.',
            'nip' => '198409022022212037',
            'jabatan' => 'Koordinator Kokurikuler',
            'keahlian' => 'Koordinator Kokurikuler',
            'urutan' => 12,
        ],
        [
            'nig' => 'NIG0013',
            'name' => 'Ronian, S.Pd.I.',
            'nip' => '198406062023212036',
            'jabatan' => 'Guru UKS & Wali Kelas IX',
            'keahlian' => 'Guru UKS & Wali Kelas IX',
            'urutan' => 13,
        ],
        [
            'nig' => 'NIG0014',
            'name' => 'Tarmizi, S.IP.',
            'nip' => '199205102025211072',
            'jabatan' => 'Wali Kelas VII',
            'keahlian' => 'Wali Kelas VII & IPS',
            'urutan' => 14,
        ],
        [
            'nig' => 'NIG0015',
            'name' => 'Makmal Salim',
            'nip' => null,
            'jabatan' => 'Keamanan',
            'keahlian' => 'Keamanan Sekolah',
            'urutan' => 15,
        ],
    ];

    public function run(): void
    {
        $guruRoleId = DB::table('roles')->where('slug', 'guru')->value('id');
        if (! $guruRoleId) {
            return;
        }

        $jurusan = DB::table('jurusans')->orderBy('id')->first();
        $subJurusan = $jurusan
            ? DB::table('sub_jurusans')->where('jurusan_id', $jurusan->id)->orderBy('id')->first()
            : null;

        $akunRows = [];

        foreach (self::STRUKTUR_PERSONNEL as $index => $person) {
            $urutanPadded = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            $email = "guru.{$urutanPadded}@smpn3sungaimandau.sch.id";
            $password = "Guru#{$urutanPadded}!";

            $user = User::query()->where('nomor_induk', $person['nig'])->first()
                ?? User::query()->where('email', $email)->first();

            if ($user) {
                $user->update([
                    'email' => $email,
                    'name' => $person['name'],
                    'role_id' => $guruRoleId,
                    'nomor_induk' => $person['nig'],
                    'no_hp' => '0813'.str_pad((string) (100000 + $index + 1), 8, '0', STR_PAD_LEFT),
                    'alamat' => 'SMP Negeri 3 Sungai Mandau, Kec. Sungai Mandau, Kab. Siak',
                    'is_active' => true,
                ]);
            } else {
                $user = User::query()->create([
                    'email' => $email,
                    'name' => $person['name'],
                    'role_id' => $guruRoleId,
                    'nomor_induk' => $person['nig'],
                    'no_hp' => '0813'.str_pad((string) (100000 + $index + 1), 8, '0', STR_PAD_LEFT),
                    'alamat' => 'SMP Negeri 3 Sungai Mandau, Kec. Sungai Mandau, Kab. Siak',
                    'is_active' => true,
                    'password' => $password,
                ]);
            }

            Teacher::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nig' => $person['nig'],
                    'nip' => $person['nip'],
                    'jurusan_id' => $jurusan?->id,
                    'sub_jurusan_id' => $subJurusan?->id,
                    'keahlian_jurusan' => $person['keahlian'],
                    'jabatan_struktural' => $person['jabatan'],
                    'urutan_struktur' => $person['urutan'],
                    'is_kepala_jurusan' => false,
                ]
            );

            $akunRows[] = [
                'nig' => $person['nig'],
                'nip' => $person['nip'] ?? '-',
                'nama' => $person['name'],
                'jabatan' => $person['jabatan'],
                'email' => $email,
                'password' => $password,
            ];
        }

        $this->exportAkunGuru($akunRows);
    }

    private function exportAkunGuru(array $akunRows): void
    {
        $lines = [
            '# Akun Guru & Struktur SMP Negeri 3 Sungai Mandau',
            '',
            '- Tahun Pelajaran: `2025 / 2026`',
            '- Pola password: `Guru#{urutan_2digit}!`',
            '',
            '| NIG | NIP | Nama | Jabatan | Email | Password |',
            '| --- | --- | --- | --- | --- | --- |',
        ];

        foreach ($akunRows as $row) {
            $lines[] = '| `'.$row['nig'].'` | `'.$row['nip'].'` | '.$row['nama'].' | '.$row['jabatan'].' | `'.$row['email'].'` | `'.$row['password'].'` |';
        }

        File::put(base_path('akunguru.md'), implode(PHP_EOL, $lines).PHP_EOL);
    }
}
