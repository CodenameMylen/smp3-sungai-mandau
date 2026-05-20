<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'nama' => 'Administrasi',
                'slug' => 'administrasi',
                'deskripsi' => 'Pengelola sistem sekolah',
            ],
            [
                'nama' => 'Guru',
                'slug' => 'guru',
                'deskripsi' => 'Pendidik dan pengajar',
            ],
            [
                'nama' => 'Siswa',
                'slug' => 'siswa',
                'deskripsi' => 'Peserta didik',
            ],
            [
                'nama' => 'Pendaftar',
                'slug' => 'pendaftar',
                'deskripsi' => 'Calon siswa atau guru baru yang sedang mendaftar',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['slug' => $role['slug']],
                array_merge($role, [
                    'updated_at' => now(),
                    'created_at' => now(),
                ])
            );
        }
    }
}
