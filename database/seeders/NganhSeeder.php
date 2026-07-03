<?php

namespace Database\Seeders;

use App\Models\Nganh;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NganhSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Nganh::insert([
            [
                'MaNganh' => 'NCNTT',
                'TenNganh' => 'Công nghệ phần mềm',
                'MaKhoa' => 'CNTT'
            ],
            [
                'MaNganh' => 'NNNA',
                'TenNganh' => 'Ngôn ngữ Anh',
                'MaKhoa' => 'NNA'
            ],
            [
                'MaNganh' => 'NQTKD',
                'TenNganh' => 'Quản trị kinh doanh',
                'MaKhoa' => 'QTKD'
            ],
            [
                'MaNganh' => 'NKT',
                'TenNganh' => 'Kế toán',
                'MaKhoa' => 'TCKT'
            ],
            [
                'MaNganh' => 'NTCNH',
                'TenNganh' => 'Tài chính - Ngân hàng',
                'MaKhoa' => 'TCKT'
            ],
            [
                'MaNganh' => 'NMARKETING',
                'TenNganh' => 'Marketing',
                'MaKhoa' => 'TM'
            ],
            [
                'MaNganh' => 'NCNKTP',
                'TenNganh' => 'Công nghệ thực phẩm',
                'MaKhoa' => 'CNTP'
            ],
            [
                'MaNganh' => 'NCNSH',
                'TenNganh' => 'Công nghệ sinh học',
                'MaKhoa' => 'SHMT'
            ],
            [
                'MaNganh' => 'NDD',
                'TenNganh' => 'Đảm bảo chất lượng và An toàn thực phẩm',
                'MaKhoa' => 'CNTP'
            ],
            [
                'MaNganh' => 'NCK',
                'TenNganh' => 'Công nghệ kỹ thuật cơ khí',
                'MaKhoa' => 'CK'
            ],
            [
                'MaNganh' => 'NDTDT',
                'TenNganh' => 'Công nghệ kỹ thuật điện - điện tử',
                'MaKhoa' => 'DDT'
            ],
            [
                'MaNganh' => 'NTDH',
                'TenNganh' => 'Công nghệ kỹ thuật điều khiển và tự động hóa',
                'MaKhoa' => 'DDT'
            ],
            [
                'MaNganh' => 'NMTT',
                'TenNganh' => 'Công nghệ kỹ thuật môi trường',
                'MaKhoa' => 'SHMT'
            ],
            [
                'MaNganh' => 'NLUAT',
                'TenNganh' => 'Luật kinh tế',
                'MaKhoa' => 'TM'
            ],
            [
                'MaNganh' => 'NDLKH',
                'TenNganh' => 'Du lịch và lữ hành',
                'MaKhoa' => 'TMDL'
            ],
            [
                'MaNganh' => 'NKS',
                'TenNganh' => 'Quản trị khách sạn',
                'MaKhoa' => 'TMDL'
            ]
        ]);
    }
}
