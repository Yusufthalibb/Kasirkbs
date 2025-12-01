<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaksi;

class TransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $transaksis = [
            [
                'kode' => 'TRX001',
                'total' => 25000,
                'status' => 'pending',
            ],
            [
                'kode' => 'TRX002',
                'total' => 75000,
                'status' => 'selesai',
            ],
            [
                'kode' => 'TRX003',
                'total' => 150000,
                'status' => 'pending',
            ],
        ];

        foreach ($transaksis as $trx) {
            Transaksi::create($trx);
        }
    }
}
