<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LopHocPhan;
use App\Models\MonHoc;
use App\Models\NhanVienTruong;

class LopHocPhanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = LopHocPhan::with(['monHoc', 'giangVien']);
        if ($search) {
            $query->where('MaLopHP', 'like', "%{$search}%")
                  ->orWhere('TenLopHP', 'like', "%{$search}%");
        }

        $lophps = $query->paginate(15);
        return view('admin.lophp.index', compact('lophps', 'search'));
    }

    public function create()
    {
        $monhocs = MonHoc::all();
        $giangviens = NhanVienTruong::where('Role', '!=', 'admin')->get();
        return view('admin.lophp.create', compact('monhocs', 'giangviens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaLopHP' => 'required|string|max:15|unique:LopHocPhan,MaLopHP',
            'TenLopHP' => 'required|string|max:100',
            'MaMon' => 'required|exists:MonHoc,MaMonHoc',
            'MaNV' => 'nullable|exists:NhanVienTruong,MaNV',
            'HocKy' => 'required|integer|min:1|max:3',
            'NamHoc' => 'required|string|max:20',
        ]);

        LopHocPhan::create($request->all());

        return redirect()->route('admin.lophp.index')->with('success', 'Thêm Lớp Học Phần thành công!');
    }

    public function edit($id)
    {
        $lophp = LopHocPhan::findOrFail($id);
        $monhocs = MonHoc::all();
        $giangviens = NhanVienTruong::where('Role', '!=', 'admin')->get();
        return view('admin.lophp.edit', compact('lophp', 'monhocs', 'giangviens'));
    }

    public function update(Request $request, $id)
    {
        $lophp = LopHocPhan::findOrFail($id);
        
        $request->validate([
            'TenLopHP' => 'required|string|max:100',
            'MaMon' => 'required|exists:MonHoc,MaMonHoc',
            'MaNV' => 'nullable|exists:NhanVienTruong,MaNV',
            'HocKy' => 'required|integer|min:1|max:3',
            'NamHoc' => 'required|string|max:20',
        ]);

        $lophp->update($request->except('MaLopHP'));

        return redirect()->route('admin.lophp.index')->with('success', 'Cập nhật Lớp Học Phần thành công!');
    }

    public function destroy($id)
    {
        $lophp = LopHocPhan::findOrFail($id);
        $lophp->delete();

        return redirect()->route('admin.lophp.index')->with('success', 'Đã xóa Lớp Học Phần thành công!');
    }
}
