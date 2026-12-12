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
                'nama' => 'Program Reguler (Kurikulum Merdeka)',
                'sub' => [
                    ['kode' => '1.1', 'nama' => 'SMP Negeri 3 Sungai Mandau'],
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
