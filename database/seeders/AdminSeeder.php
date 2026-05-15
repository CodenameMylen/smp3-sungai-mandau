<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = DB::table('roles')->where('slug', 'administrasi')->first();
        $guruRole = DB::table('roles')->where('slug', 'guru')->first();
        $siswaRole = DB::table('roles')->where('slug', 'siswa')->first();

        $jurusan = DB::table('jurusans')->orderBy('id')->first();
        $subJurusan = DB::table('sub_jurusans')->where('jurusan_id', $jurusan?->id)->orderBy('id')->first();

        $adminAccounts = [
            [
                'email' => 'admin@smkadiwiyata.sch.id',
                'name' => 'Admin SMK Adiwiyata 1',
                'nomor_induk' => 'ADM0001',
                'no_hp' => '081200000001',
                'alamat' => 'Kantor Administrasi SMK Adiwiyata',
                'password' => 'Admin#0001!',
            ],
            [
                'email' => 'admin2@smkadiwiyata.sch.id',
                'name' => 'Admin SMK Adiwiyata 2',
                'nomor_induk' => 'ADM0002',
                'no_hp' => '081200000002',
                'alamat' => 'Unit Kurikulum SMK Adiwiyata',
                'password' => 'Admin#0002!',
            ],
            [
                'email' => 'admin3@smkadiwiyata.sch.id',
                'name' => 'Admin SMK Adiwiyata 3',
                'nomor_induk' => 'ADM0003',
                'no_hp' => '081200000003',
                'alamat' => 'Unit Kesiswaan SMK Adiwiyata',
                'password' => 'Admin#0003!',
            ],
        ];

        foreach ($adminAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'role_id' => $adminRole?->id,
                    'nomor_induk' => $account['nomor_induk'],
                    'no_hp' => $account['no_hp'],
                    'alamat' => $account['alamat'],
                    'is_active' => true,
                    'password' => $account['password'],
                ]
            );
        }

        $guru = User::updateOrCreate(
            ['email' => 'guru@smkadiwiyata.sch.id'],
            [
                'name' => 'Guru Uji Coba',
                'role_id' => $guruRole?->id,
                'nomor_induk' => 'NIG0001',
                'no_hp' => '081200000011',
                'alamat' => 'Alamat Guru Uji Coba',
                'is_active' => true,
                'password' => 'GuruUji#0001!',
            ]
        );

        Teacher::query()->updateOrCreate(
            ['user_id' => $guru->id],
            [
                'nig' => 'NIG0001',
                'nip' => '198812312010011001',
                'jurusan_id' => $jurusan?->id,
                'sub_jurusan_id' => $subJurusan?->id,
                'keahlian_jurusan' => $jurusan?->nama ?? 'Umum',
            ]
        );

        $siswa = User::updateOrCreate(
            ['email' => 'siswa@smkadiwiyata.sch.id'],
            [
                'name' => 'Siswa Uji Coba',
                'role_id' => $siswaRole?->id,
                'nomor_induk' => 'NIS0001',
                'no_hp' => '081200000012',
                'alamat' => 'Alamat Siswa Uji Coba',
                'is_active' => true,
                'password' => 'Siswa@123',
            ]
        );

        Student::query()->updateOrCreate(
            ['user_id' => $siswa->id],
            [
                'nis' => 'NIS0001',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2008-01-10',
                'no_hp_orang_tua' => '081200000004',
                'jurusan_id' => $jurusan?->id,
                'sub_jurusan_id' => $subJurusan?->id,
            ]
        );
    }
}
