<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'kode' => '1',
                'nama' => 'Teknik Konstruksi & Perumahan',
                'sub' => [
                    ['kode' => '1.1', 'nama' => 'Teknik Konstruksi dan Perumahan'],
                ],
            ],
            [
                'kode' => '2',
                'nama' => 'Desain Permodelan & Informasi Bangunan',
                'sub' => [
                    ['kode' => '2.1', 'nama' => 'Desain Pemodelan dan Informasi Bangunan'],
                ],
            ],
            [
                'kode' => '3',
                'nama' => 'Teknik Mesin',
                'sub' => [
                    ['kode' => '3.1', 'nama' => 'Teknik Pemesinan'],
                ],
            ],
            [
                'kode' => '4',
                'nama' => 'Teknik Otomotif',
                'sub' => [
                    ['kode' => '4.1', 'nama' => 'Teknik Kendaraan Ringan'],
                    ['kode' => '4.2', 'nama' => 'Teknik Sepeda Motor'],
                    ['kode' => '4.3', 'nama' => 'Teknik Bodi Kendaraan Ringan'],
                ],
            ],
            [
                'kode' => '5',
                'nama' => 'Teknik Pengelasan & Fabrikasi Logam',
                'sub' => [
                    ['kode' => '5.1', 'nama' => 'Teknik Pengelasan'],
                ],
            ],
            [
                'kode' => '6',
                'nama' => 'Elektronika',
                'sub' => [
                    ['kode' => '6.1', 'nama' => 'Teknik Audio Video'],
                    ['kode' => '6.2', 'nama' => 'Teknik Elektronika Industri'],
                ],
            ],
            [
                'kode' => '7',
                'nama' => 'Kimia Analisis',
                'sub' => [
                    ['kode' => '7.1', 'nama' => 'Analisis Pengujian Laboratorium'],
                ],
            ],
            [
                'kode' => '8',
                'nama' => 'Teknik Kimia Industri',
                'sub' => [
                    ['kode' => '8.1', 'nama' => 'Teknik Kimia Industri'],
                ],
            ],
            [
                'kode' => '9',
                'nama' => 'Ketenagalistrikan',
                'sub' => [
                    ['kode' => '9.1', 'nama' => 'Teknik Instalasi Tenaga Listrik'],
                    ['kode' => '9.2', 'nama' => 'Teknik Jaringan Tenaga Listrik'],
                    ['kode' => '9.3', 'nama' => 'Teknik Pemanasan Tata Udara dan Pendinginan'],
                ],
            ],
            [
                'kode' => '10',
                'nama' => 'Teknik Geospasial',
                'sub' => [
                    ['kode' => '10.1', 'nama' => 'Teknik Geomatika'],
                ],
            ],
            [
                'kode' => '11',
                'nama' => 'Pengembangan Perangkat Lunak & Gim',
                'sub' => [
                    ['kode' => '11.1', 'nama' => 'Rekayasa Perangkat Lunak'],
                ],
            ],
            [
                'kode' => '12',
                'nama' => 'Teknik Jaringan Komputer & Telekomunikasi',
                'sub' => [
                    ['kode' => '12.1', 'nama' => 'Teknik Komputer dan Jaringan'],
                ],
            ],
        ];

        foreach ($items as $item) {
            $slug = Str::slug($item['nama']);

            DB::table('jurusans')->updateOrInsert(
                ['kode' => $item['kode']],
                [
                    'nama' => $item['nama'],
                    'slug' => $slug,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            $jurusan = DB::table('jurusans')->where('kode', $item['kode'])->first();

            foreach ($item['sub'] as $sub) {
                DB::table('sub_jurusans')->updateOrInsert(
                    ['kode' => $sub['kode']],
                    [
                        'jurusan_id' => $jurusan->id,
                        'nama' => $sub['nama'],
                        'slug' => Str::slug($sub['nama'].'-'.$sub['kode']),
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
