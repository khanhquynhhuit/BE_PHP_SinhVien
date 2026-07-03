<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\NhanVienTruong;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kiểm tra xem đã có admin chưa
        if (!NhanVienTruong::where('Role', 'admin')->exists()) {
            NhanVienTruong::create([
                'MaNV' => 'ADMIN001',
                'HoTen' => 'Quản Trị Viên Hệ Thống',
                'Email' => 'admin@admin.com',
                'SDT' => '0123456789',
                'GioiTinh' => 'Nam',
                'Password' => Hash::make('123456'), // Mật khẩu mặc định là 123456
                'Role' => 'admin',
                'Avatar' => 'uploads/requests/0000000000.jpg'
            ]);
        }
    }
}
