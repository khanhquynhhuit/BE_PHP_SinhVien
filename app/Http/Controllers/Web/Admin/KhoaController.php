<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Khoa;

class KhoaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Khoa::query();
        if ($search) {
            $query->where('MaKhoa', 'like', "%{$search}%")
                  ->orWhere('TenKhoa', 'like', "%{$search}%");
        }

        $khoas = $query->paginate(15);
        return view('admin.khoa.index', compact('khoas', 'search'));
    }

    public function create()
    {
        return view('admin.khoa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaKhoa' => 'required|string|max:10|unique:Khoa,MaKhoa',
            'TenKhoa' => 'required|string|max:100',
        ]);

        Khoa::create($request->all());

        return redirect()->route('admin.khoa.index')->with('success', 'Thêm Khoa thành công!');
    }

    public function edit($id)
    {
        $khoa = Khoa::findOrFail($id);
        return view('admin.khoa.edit', compact('khoa'));
    }

    public function update(Request $request, $id)
    {
        $khoa = Khoa::findOrFail($id);
        
        $request->validate([
            'TenKhoa' => 'required|string|max:100',
        ]);

        $khoa->update($request->except('MaKhoa'));

        return redirect()->route('admin.khoa.index')->with('success', 'Cập nhật Khoa thành công!');
    }

    public function destroy($id)
    {
        $khoa = Khoa::findOrFail($id);
        
        // Cảnh báo: thực tế cần kiểm tra xem khoa có ngành nào không trước khi xóa
        // Tạm thời cho phép xóa trực tiếp hoặc cấu hình cascade
        $khoa->delete();

        return redirect()->route('admin.khoa.index')->with('success', 'Đã xóa Khoa thành công!');
    }
}
