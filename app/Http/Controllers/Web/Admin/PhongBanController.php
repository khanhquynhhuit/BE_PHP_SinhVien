<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PhongBan;

class PhongBanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = PhongBan::query();
        if ($search) {
            $query->where('MaPhong', 'like', "%{$search}%")
                  ->orWhere('TenPhong', 'like', "%{$search}%");
        }

        $phongbans = $query->paginate(15);
        return view('admin.phongban.index', compact('phongbans', 'search'));
    }

    public function create()
    {
        return view('admin.phongban.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaPhong' => 'required|string|max:10|unique:PhongBan,MaPhong',
            'TenPhong' => 'required|string|max:100',
        ]);

        PhongBan::create($request->all());

        return redirect()->route('admin.phongban.index')->with('success', 'Thêm Phòng Ban thành công!');
    }

    public function edit($id)
    {
        $phongban = PhongBan::findOrFail($id);
        return view('admin.phongban.edit', compact('phongban'));
    }

    public function update(Request $request, $id)
    {
        $phongban = PhongBan::findOrFail($id);
        
        $request->validate([
            'TenPhong' => 'required|string|max:100',
        ]);

        $phongban->update($request->except('MaPhong'));

        return redirect()->route('admin.phongban.index')->with('success', 'Cập nhật Phòng Ban thành công!');
    }

    public function destroy($id)
    {
        $phongban = PhongBan::findOrFail($id);
        $phongban->delete();

        return redirect()->route('admin.phongban.index')->with('success', 'Đã xóa Phòng Ban thành công!');
    }
}
