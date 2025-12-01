<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BarangSeeder extends Seeder
{
    public function run()
    {
        DB::table('produks')->insert([
            [
                'kode' => 'SRG-001',
                'nama' => 'Seragam Putih Abu',
                'harga' => 150000,
                'stok' => 20,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'SRG-002',
                'nama' => 'Seragam Olahraga',
                'harga' => 120000,
                'stok' => 15,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'ATK-001',
                'nama' => 'Buku Tulis Sidu 38 Lembar',
                'harga' => 5000,
                'stok' => 100,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'ATK-002',
                'nama' => 'Pulpen Snowman Hitam',
                'harga' => 6000,
                'stok' => 80,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'FD-001',
                'nama' => 'Roti Sobek Coklat',
                'harga' => 7000,
                'stok' => 40,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'FD-002',
                'nama' => 'Aqua 600ml',
                'harga' => 4000,
                'stok' => 60,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kode' => 'FD-003',
                'nama' => 'Teh Pucuk Harum',
                'harga' => 5000,
                'stok' => 55,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
