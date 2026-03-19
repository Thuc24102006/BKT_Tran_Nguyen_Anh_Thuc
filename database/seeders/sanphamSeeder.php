<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\sanpham;
class sanphamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for($i = 1; $i <= 100; $i++) {
            sanpham::create([
                'TenSp' => "San pham $i",
                'Loai' => "Loai $i",
                'Gia' => "" . ($i * 1000),
                'Nhacungcap' => "Nha cung cap $i",
            ]);
        }
    }
}


