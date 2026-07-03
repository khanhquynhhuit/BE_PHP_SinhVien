<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LopHanhChinh;
use App\Models\Nganh;
use App\Models\NhanVienTruong;

class LopHanhChinhController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = LopHanhChinh::with(['nganh', 'coVan']);
        if ($search) {
            $query->where('MaLopHC', 'like', "%{$search}%")
                  ->orWhere('TenLopHC', 'like', "%{$search}%");
        }

        $lophcs = $query->paginate(15);
        return view('admin.lophc.index', compact('lophcs', 'search'));
    }

    public function create()
    {
        $nganhs = Nganh::all();
        $covans = NhanVienTruong::where('Role', '!=', 'admin')->get(); // Giả sử cố vấn không phải là admin
        return view('admin.lophc.create', compact('nganhs', 'covans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaLopHC' => 'required|string|max:10|unique:LopHanhChinh,MaLopHC',
            'TenLopHC' => 'required|string|max:100',
            'SiSo' => 'required|integer|min:0',
            'MaNganh' => 'required|exists:Nganh,MaNganh',
            'MaCoVan' => 'nullable|exists:NhanVienTruong,MaNV',
        ]);

        LopHanhChinh::create($request->all());

        return redirect()->route('admin.lophc.index')->with('success', 'Thêm Lớp Hành Chính thành công!');
    }

    public function edit($id)
    {
        $lophc = LopHanhChinh::findOrFail($id);
        $nganhs = Nganh::all();
        $covans = NhanVienTruong::where('Role', '!=', 'admin')->get();
        return view('admin.lophc.edit', compact('lophc', 'nganhs', 'covans'));
    }

    public function update(Request $request, $id)
    {
        $lophc = LopHanhChinh::findOrFail($id);
        
        $request->validate([
            'TenLopHC' => 'required|string|max:100',
            'SiSo' => 'required|integer|min:0',
            'MaNganh' => 'required|exists:Nganh,MaNganh',
            'MaCoVan' => 'nullable|exists:NhanVienTruong,MaNV',
        ]);

        $lophc->update($request->except('MaLopHC'));

        return redirect()->route('admin.lophc.index')->with('success', 'Cập nhật Lớp Hành Chính thành công!');
    }

    public function destroy($id)
    {
        $lophc = LopHanhChinh::findOrFail($id);
        $lophc->delete();

        return redirect()->route('admin.lophc.index')->with('success', 'Đã xóa Lớp Hành Chính thành công!');
    }
}
