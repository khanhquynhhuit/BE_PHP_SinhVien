<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MonHoc;

class MonHocController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = MonHoc::query();
        if ($search) {
            $query->where('MaMonHoc', 'like', "%{$search}%")
                  ->orWhere('TenMonHoc', 'like', "%{$search}%");
        }

        $monhocs = $query->paginate(15);
        return view('admin.monhoc.index', compact('monhocs', 'search'));
    }

    public function create()
    {
        return view('admin.monhoc.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaMonHoc' => 'required|string|max:10|unique:MonHoc,MaMonHoc',
            'TenMonHoc' => 'required|string|max:100',
            'SoTinChi' => 'required|integer|min:1|max:15',
        ]);

        MonHoc::create($request->all());

        return redirect()->route('admin.monhoc.index')->with('success', 'Thêm Môn Học thành công!');
    }

    public function edit($id)
    {
        $monhoc = MonHoc::findOrFail($id);
        return view('admin.monhoc.edit', compact('monhoc'));
    }

    public function update(Request $request, $id)
    {
        $monhoc = MonHoc::findOrFail($id);
        
        $request->validate([
            'TenMonHoc' => 'required|string|max:100',
            'SoTinChi' => 'required|integer|min:1|max:15',
        ]);

        $monhoc->update($request->except('MaMonHoc'));

        return redirect()->route('admin.monhoc.index')->with('success', 'Cập nhật Môn Học thành công!');
    }

    public function destroy($id)
    {
        $monhoc = MonHoc::findOrFail($id);
        $monhoc->delete();

        return redirect()->route('admin.monhoc.index')->with('success', 'Đã xóa Môn Học thành công!');
    }
}
