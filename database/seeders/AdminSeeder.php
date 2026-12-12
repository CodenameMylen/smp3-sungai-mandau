<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = DB::table('roles')->where('slug', 'administrasi')->first();

        $adminAccounts = [
            [
                'email' => 'admin@smpn3sungaimandau.sch.id',
                'name' => 'Admin SMPN 3 Sungai Mandau 1',
                'nomor_induk' => 'ADM0001',
                'no_hp' => '081200000001',
                'alamat' => 'Kantor Administrasi SMP Negeri 3 Sungai Mandau, Kec. Sungai Mandau, Kab. Siak',
                'password' => 'Admin#0001!',
            ],
            [
                'email' => 'admin2@smpn3sungaimandau.sch.id',
                'name' => 'Admin SMPN 3 Sungai Mandau 2',
                'nomor_induk' => 'ADM0002',
                'no_hp' => '081200000002',
                'alamat' => 'Unit Kurikulum SMP Negeri 3 Sungai Mandau, Kec. Sungai Mandau, Kab. Siak',
                'password' => 'Admin#0002!',
            ],
            [
                'email' => 'admin3@smpn3sungaimandau.sch.id',
                'name' => 'Admin SMPN 3 Sungai Mandau 3',
                'nomor_induk' => 'ADM0003',
                'no_hp' => '081200000003',
                'alamat' => 'Unit Kesiswaan SMP Negeri 3 Sungai Mandau, Kec. Sungai Mandau, Kab. Siak',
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
    }
}
