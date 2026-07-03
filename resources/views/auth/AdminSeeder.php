<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\NhanVienTruong;

class AdminSeeder extends Seeder
{

    public function run(): void
    {
        if (!NhanVienTruong::where('Role', 'admin')->exists()) {
            NhanVienTruong::create([
                'MaNV' => 'ADMIN001',
                'HoTen' => 'Quản Trị Viên Hệ Thống',
                'Email' => 'admin@admin.com',
                'SDT' => '0123456789',
                'GioiTinh' => 'Nam',
                'Password' => Hash::make('123456'), 
                'Role' => 'admin',
            ]);
        }
    }
}
