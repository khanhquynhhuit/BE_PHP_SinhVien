<?php

namespace Database\Seeders;

use App\Models\LopHanhChinh;
use App\Models\SinhVien;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SinhVienSeeder extends Seeder
{
    public function run(): void
    {
        $dsLop = LopHanhChinh::pluck('MaLopHC')->toArray();

        for ($i = 1; $i <= 300; $i++) {

            $namNhapHoc = rand(22, 25);

            $mssv = sprintf(
                '20%d%04d',
                $namNhapHoc,
                $i
            );

            SinhVien::create([
                'MSSV' => $mssv,
                'HoTen' => fake('vi_VN')->name(),
                'NgaySinh' => fake()->dateTimeBetween(
                    '1999-01-01',
                    '2007-12-31'
                )->format('Y-m-d'),
                'GioiTinh' => rand(0, 1) ? 'Nam' : 'Nữ',
                'SDT' => '0' . rand(300000000, 999999999),
                'Email' => "sv{$mssv}@student.huit.edu.vn",
                'Password' => Hash::make('123456'),
                'DiaChi' => fake('vi_VN')->address(),
                'MaLopHC' => $dsLop[array_rand($dsLop)],
                'Avatar' => 'uploads/requests/0000000000.jpg'
            ]);
        }
    }
}