<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SinhVien;
use App\Models\NhanVienTruong;
use App\Models\LopHanhChinh;

use App\Models\Nganh;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students' => SinhVien::count(),
            'total_staffs' => NhanVienTruong::count(),
            'total_lophc' => LopHanhChinh::count(),

            'total_nganh' => Nganh::count()
        ];

        // Lấy 5 sinh viên mới nhất
        $recent_students = SinhVien::orderBy('MSSV', 'desc')->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recent_students'));
    }
}
