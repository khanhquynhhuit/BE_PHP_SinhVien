<?php

namespace Database\Seeders;

use App\Models\LopHanhChinh;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LopHanhChinhSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LopHanhChinh::insert([
            // Công nghệ phần mềm
            [
                'MaLopHC' => '13DHCNPM01',
                'TenLopHC' => '13DHCNPM01',
                'MaNganh' => 'NCNTT'
            ],
            [
                'MaLopHC' => '13DHCNPM02',
                'TenLopHC' => '13DHCNPM02',
                'MaNganh' => 'NCNTT'
            ],
            [
                'MaLopHC' => '14DHCNPM01',
                'TenLopHC' => '14DHCNPM01',
                'MaNganh' => 'NCNTT'
            ],
            [
                'MaLopHC' => '14DHCNPM02',
                'TenLopHC' => '14DHCNPM02',
                'MaNganh' => 'NCNTT'
            ],
            [
                'MaLopHC' => '15DHCNPM01',
                'TenLopHC' => '15DHCNPM01',
                'MaNganh' => 'NCNTT'
            ],

            // Ngôn ngữ Anh
            [
                'MaLopHC' => '13DHNNA01',
                'TenLopHC' => '13DHNNA01',
                'MaNganh' => 'NNNA'
            ],
            [
                'MaLopHC' => '14DHNNA01',
                'TenLopHC' => '14DHNNA01',
                'MaNganh' => 'NNNA'
            ],
            [
                'MaLopHC' => '15DHNNA01',
                'TenLopHC' => '15DHNNA01',
                'MaNganh' => 'NNNA'
            ],

            // Quản trị kinh doanh
            [
                'MaLopHC' => '13DHQTKD01',
                'TenLopHC' => '13DHQTKD01',
                'MaNganh' => 'NQTKD'
            ],
            [
                'MaLopHC' => '14DHQTKD01',
                'TenLopHC' => '14DHQTKD01',
                'MaNganh' => 'NQTKD'
            ],
            [
                'MaLopHC' => '15DHQTKD01',
                'TenLopHC' => '15DHQTKD01',
                'MaNganh' => 'NQTKD'
            ],

            // Kế toán
            [
                'MaLopHC' => '13DHKT01',
                'TenLopHC' => '13DHKT01',
                'MaNganh' => 'NKT'
            ],
            [
                'MaLopHC' => '14DHKT01',
                'TenLopHC' => '14DHKT01',
                'MaNganh' => 'NKT'
            ],

            // Tài chính - Ngân hàng
            [
                'MaLopHC' => '13DHTCNH01',
                'TenLopHC' => '13DHTCNH01',
                'MaNganh' => 'NTCNH'
            ],
            [
                'MaLopHC' => '14DHTCNH01',
                'TenLopHC' => '14DHTCNH01',
                'MaNganh' => 'NTCNH'
            ],

            // Marketing
            [
                'MaLopHC' => '13DHMKT01',
                'TenLopHC' => '13DHMKT01',
                'MaNganh' => 'NMARKETING'
            ],
            [
                'MaLopHC' => '14DHMKT01',
                'TenLopHC' => '14DHMKT01',
                'MaNganh' => 'NMARKETING'
            ],

            // Công nghệ thực phẩm
            [
                'MaLopHC' => '13DHCNTP01',
                'TenLopHC' => '13DHCNTP01',
                'MaNganh' => 'NCNKTP'
            ],

            // Công nghệ sinh học
            [
                'MaLopHC' => '13DHCNSH01',
                'TenLopHC' => '13DHCNSH01',
                'MaNganh' => 'NCNSH'
            ],

            // Cơ khí
            [
                'MaLopHC' => '13DHCK01',
                'TenLopHC' => '13DHCK01',
                'MaNganh' => 'NCK'
            ],

            // Điện - Điện tử
            [
                'MaLopHC' => '13DHDT01',
                'TenLopHC' => '13DHDT01',
                'MaNganh' => 'NDTDT'
            ],

            // Tự động hóa
            [
                'MaLopHC' => '13DHTDH01',
                'TenLopHC' => '13DHTDH01',
                'MaNganh' => 'NTDH'
            ],

            // Môi trường
            [
                'MaLopHC' => '13DHMT01',
                'TenLopHC' => '13DHMT01',
                'MaNganh' => 'NMTT'
            ],

            // Luật kinh tế
            [
                'MaLopHC' => '13DHLKT01',
                'TenLopHC' => '13DHLKT01',
                'MaNganh' => 'NLUAT'
            ],

            // Du lịch
            [
                'MaLopHC' => '13DHDL01',
                'TenLopHC' => '13DHDL01',
                'MaNganh' => 'NDLKH'
            ],

            // Quản trị khách sạn
            [
                'MaLopHC' => '13DHKS01',
                'TenLopHC' => '13DHKS01',
                'MaNganh' => 'NKS'
            ]
        ]);
    }
}
