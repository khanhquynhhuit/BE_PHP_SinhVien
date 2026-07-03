<?php

namespace App\Http\Controllers\Web\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LopHanhChinh;


class ClassController extends Controller
{
    public function index()
    {
        $staff = Auth::guard('staff')->user();

        // Các lớp hành chính mà nhân viên/giảng viên này làm cố vấn
        $lopHanhChinhs = LopHanhChinh::with('nganh')
                            ->where('MaCoVan', $staff->MaNV)
                            ->get();

        return view('staff.classes.index', compact('lopHanhChinhs'));
    }

    public function showHanhChinh($id)
    {
        $staff = Auth::guard('staff')->user();

        $lop = LopHanhChinh::with(['sinhViens.lopHanhChinh', 'nganh'])
                ->where('MaLopHC', $id)
                ->where('MaCoVan', $staff->MaNV)
                ->firstOrFail();

        return view('staff.classes.show_hanhchinh', compact('lop'));
    }


}
