<?php

namespace Database\Seeders;

use App\Models\LopHanhChinh;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            KhoaSeeder::class,
            NganhSeeder::class,
            PhongBanSeeder::class,
            NhanVienTruongSeeder::class,
            LopHanhChinhSeeder::class,
            SinhVienSeeder::class
        ]);
    }
}
