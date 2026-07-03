<?php

namespace Database\Seeders;

use App\Models\NhanVienTruong;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NhanVienTruongSeeder extends Seeder
{
    public function run(): void
    {
        $khoas = [
             'CNTT',
    'NNA',
    'QTKD',
    'TCKT',
    'TMDL',
    'CNTP',
    'CNHH',
    'CK',
    'DDT',
    'MTTT',
    'KHUD',
    'SHMT',
    'TM'
        ];

        $phongs = [
            'PB00000001',
            'PB00000002',
            'PB00000003',
            'PB00000004',
            'PB00000005',
            'PB00000006',
            'PB00000007',
            'PB00000008',
            'PB00000009',
            'PB00000010',
            'PB00000011',
            'PB00000012'
        ];

        // 30 giảng viên
        for ($i = 1; $i <= 30; $i++) {

            NhanVienTruong::create([
                'MaNV' => 'GV' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'HoTen' => fake('vi_VN')->name(),
                'NgaySinh' => fake()->dateTimeBetween('-60 years', '-25 years'),
                'GioiTinh' => rand(0, 1) ? 'Nam' : 'Nữ',
                'Email' => "gv{$i}@huit.edu.vn",
                'Password' => Hash::make('123456'),
                'Role' => 'giangvien',
                'MaKhoa' => $khoas[array_rand($khoas)],
                'MaPhong' => null,
                'Avatar' => 'uploads/requests/0000000000.jpg'
            ]);
        }

        // 20 nhân viên
        for ($i = 1; $i <= 20; $i++) {

            NhanVienTruong::create([
                'MaNV' => 'NV' . str_pad($i, 8, '0', STR_PAD_LEFT),
                'HoTen' => fake('vi_VN')->name(),
                'NgaySinh' => fake()->dateTimeBetween('-55 years', '-22 years'),
                'GioiTinh' => rand(0, 1) ? 'Nam' : 'Nữ',
                'Email' => "nv{$i}@huit.edu.vn",
                'Password' => Hash::make('123456'),
                'Role' => 'nhanvien',
                'MaKhoa' => null,
                'MaPhong' => $phongs[array_rand($phongs)],
                'Avatar' => 'uploads/requests/0000000000.jpg'
            ]);
        }

        // // 1 tài khoản admin
        // NhanVienTruong::create([
        //     'MaNV' => 'ADMIN0001',
        //     'HoTen' => 'Quản trị hệ thống',
        //     'NgaySinh' => '1990-01-01',
        //     'GioiTinh' => 'Nam',
        //     'Email' => 'admin@huit.edu.vn',
        //     'Password' => Hash::make('123456'),
        //     'Role' => 'admin',
        //     'MaKhoa' => null,
        //     'MaPhong' => 'PB00000001',
        //     'Avatar' => 'uploads/requests/0000000000.jpg'
        // ]);
    }
}
