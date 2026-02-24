<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['penjualan_id' => 1,  'user_id' => 3, 'pembeli' => 'Andi Saputra',   'penjualan_kode' => 'PNJ001', 'penjualan_tanggal' => '2026-01-05'],
            ['penjualan_id' => 2,  'user_id' => 3, 'pembeli' => 'Budi Santoso',    'penjualan_kode' => 'PNJ002', 'penjualan_tanggal' => '2026-01-06'],
            ['penjualan_id' => 3,  'user_id' => 3, 'pembeli' => 'Citra Dewi',      'penjualan_kode' => 'PNJ003', 'penjualan_tanggal' => '2026-01-07'],
            ['penjualan_id' => 4,  'user_id' => 3, 'pembeli' => 'Dedi Kurniawan',  'penjualan_kode' => 'PNJ004', 'penjualan_tanggal' => '2026-01-08'],
            ['penjualan_id' => 5,  'user_id' => 3, 'pembeli' => 'Eka Putra',       'penjualan_kode' => 'PNJ005', 'penjualan_tanggal' => '2026-01-09'],
            ['penjualan_id' => 6,  'user_id' => 3, 'pembeli' => 'Fajar Nugrohy',   'penjualan_kode' => 'PNJ006', 'penjualan_tanggal' => '2026-01-10'],
            ['penjualan_id' => 7,  'user_id' => 3, 'pembeli' => 'Gilang Ramadhani', 'penjualan_kode' => 'PNJ007', 'penjualan_tanggal' => '2026-01-11'],
            ['penjualan_id' => 8,  'user_id' => 3, 'pembeli' => 'Hano Lestari',    'penjualan_kode' => 'PNJ008', 'penjualan_tanggal' => '2026-01-12'],
            ['penjualan_id' => 9,  'user_id' => 3, 'pembeli' => 'Irfan Hakim',     'penjualan_kode' => 'PNJ009', 'penjualan_tanggal' => '2026-01-13'],
            ['penjualan_id' => 10, 'user_id' => 3, 'pembeli' => 'Joko Wisolo',     'penjualan_kode' => 'PNJ010', 'penjualan_tanggal' => '2026-01-14'],
        ];
        DB::table('t_penjualan')->insert($data);
    }
}
