<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PlaystationSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('playstations')->insert([
            [
                'nama_ps' => 'PlayStation 4',
                'tipe' => 'PS4 Slim',
                'harga_sewa' => 50000,
                'stok' => 5,
                'gambar' => 'ps4.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_ps' => 'PlayStation 5',
                'tipe' => 'PS5 Digital',
                'harga_sewa' => 80000,
                'stok' => 3,
                'gambar' => 'ps5.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_ps' => 'PlayStation 3',
                'tipe' => 'PS3 Fat',
                'harga_sewa' => 30000,
                'stok' => 2,
                'gambar' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
