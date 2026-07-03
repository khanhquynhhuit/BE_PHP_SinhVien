<?php

namespace Database\Seeders;

use App\Models\Khoa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KhoaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Khoa::insert([
             [
                'MaKhoa' => 'CNTT',
                'TenKhoa' => 'Khoa Công nghệ Thông tin'
            ],
            [
                'MaKhoa' => 'NNA',
                'TenKhoa' => 'Khoa Ngoại ngữ'
            ],
            [
                'MaKhoa' => 'QTKD',
                'TenKhoa' => 'Khoa Quản trị Kinh doanh'
            ],
            [
                'MaKhoa' => 'TCKT',
                'TenKhoa' => 'Khoa Tài chính - Kế toán'
            ],
            [
                'MaKhoa' => 'TMDL',
                'TenKhoa' => 'Khoa Du lịch và Ẩm thực'
            ],
            [
                'MaKhoa' => 'CNTP',
                'TenKhoa' => 'Khoa Công nghệ Thực phẩm'
            ],
            [
                'MaKhoa' => 'CNHH',
                'TenKhoa' => 'Khoa Công nghệ Hóa học'
            ],
            [
                'MaKhoa' => 'CK',
                'TenKhoa' => 'Khoa Công nghệ Cơ khí'
            ],
            [
                'MaKhoa' => 'DDT',
                'TenKhoa' => 'Khoa Công nghệ Điện - Điện tử'
            ],
            [
                'MaKhoa' => 'MTTT',
                'TenKhoa' => 'Khoa Công nghệ May - Thời trang'
            ],
            [
                'MaKhoa' => 'KHUD',
                'TenKhoa' => 'Khoa Khoa học Ứng dụng'
            ],
            [
                'MaKhoa' => 'SHMT',
                'TenKhoa' => 'Khoa Sinh học và Môi trường'
            ],
            [
                'MaKhoa' => 'TM',
                'TenKhoa' => 'Khoa Thương mại'
            ]
        ]);
    }
}
