<?php

namespace Database\Seeders;

use App\Models\PhongBan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PhongBanSeeder extends Seeder
{


    public function run(): void
    {
        PhongBan::insert([
             [
                'MaPhong' => 'PB00000001',
                'TenPhong' => 'Phòng Công tác Sinh viên'
            ],
            [
                'MaPhong' => 'PB00000002',
                'TenPhong' => 'Phòng Tài chính - Kế toán'
            ],
            [
                'MaPhong' => 'PB00000003',
                'TenPhong' => 'Phòng Đào tạo'
            ],
            [
                'MaPhong' => 'PB00000004',
                'TenPhong' => 'Phòng Tổ chức - Hành chính'
            ],
            [
                'MaPhong' => 'PB00000005',
                'TenPhong' => 'Phòng Khảo thí và Đảm bảo chất lượng'
            ],
            [
                'MaPhong' => 'PB00000006',
                'TenPhong' => 'Phòng Quản trị - Thiết bị'
            ],
            [
                'MaPhong' => 'PB00000007',
                'TenPhong' => 'Phòng Khoa học Công nghệ'
            ],
            [
                'MaPhong' => 'PB00000008',
                'TenPhong' => 'Phòng Hợp tác Quốc tế'
            ],
            [
                'MaPhong' => 'PB00000009',
                'TenPhong' => 'Phòng Thanh tra - Pháp chế'
            ],
            [
                'MaPhong' => 'PB00000010',
                'TenPhong' => 'Phòng Công nghệ Thông tin'
            ],
            [
                'MaPhong' => 'PB00000011',
                'TenPhong' => 'Phòng Truyền thông và Tuyển sinh'
            ],
            [
                'MaPhong' => 'PB00000012',
                'TenPhong' => 'Phòng Kế hoạch - Chiến lược'
            ]
        ]);
    }
}
