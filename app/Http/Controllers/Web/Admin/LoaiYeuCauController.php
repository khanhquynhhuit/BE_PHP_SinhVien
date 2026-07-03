<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\LoaiYeuCau;
use App\Models\PhongBan;

class LoaiYeuCauController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = LoaiYeuCau::with('phongBan');
        if ($search) {
            $query->where('MaLoai', 'like', "%{$search}%")
                  ->orWhere('TenLoai', 'like', "%{$search}%");
        }

        $loaiYeuCaus = $query->paginate(15);
        return view('admin.loaiyeucau.index', compact('loaiYeuCaus', 'search'));
    }

    public function create()
    {
        $phongBans = PhongBan::all();
        return view('admin.loaiyeucau.create', compact('phongBans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaLoai' => 'required|string|max:10|unique:LoaiYeuCau,MaLoai',
            'TenLoai' => 'required|string|max:100',
            'MaPhong' => 'required|exists:PhongBan,MaPhong',
            'BieuMau' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $data = $request->all();

        if ($request->hasFile('BieuMau')) {
            $file = $request->file('BieuMau');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/templates'), $filename);
            $data['BieuMau'] = 'uploads/templates/' . $filename;
        }

        LoaiYeuCau::create($data);

        return redirect()->route('admin.loaiyeucau.index')->with('success', 'Thêm Loại yêu cầu thành công!');
    }

    public function edit($id)
    {
        $loaiYeuCau = LoaiYeuCau::findOrFail($id);
        $phongBans = PhongBan::all();
        return view('admin.loaiyeucau.edit', compact('loaiYeuCau', 'phongBans'));
    }

    public function update(Request $request, $id)
    {
        $loaiYeuCau = LoaiYeuCau::findOrFail($id);

        $request->validate([
            'TenLoai' => 'required|string|max:100',
            'MaPhong' => 'required|exists:PhongBan,MaPhong',
            'BieuMau' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ]);

        $data = $request->only(['TenLoai', 'MaPhong']);

        if ($request->hasFile('BieuMau')) {
            $file = $request->file('BieuMau');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            if ($loaiYeuCau->BieuMau && file_exists(public_path($loaiYeuCau->BieuMau))) {
                unlink(public_path($loaiYeuCau->BieuMau));
            }

            $file->move(public_path('uploads/templates'), $filename);
            $data['BieuMau'] = 'uploads/templates/' . $filename;
        }

        $loaiYeuCau->update($data);

        return redirect()->route('admin.loaiyeucau.index')->with('success', 'Cập nhật Loại yêu cầu thành công!');
    }

    public function destroy($id)
    {
        $loaiYeuCau = LoaiYeuCau::findOrFail($id);
        
        // Kiểm tra xem có YeuCau nào đang dùng loại này không
        if ($loaiYeuCau->yeuCaus()->count() > 0) {
            return redirect()->route('admin.loaiyeucau.index')->with('error', 'Không thể xóa vì đã có yêu cầu thuộc loại này trong hệ thống!');
        }

        if ($loaiYeuCau->BieuMau && file_exists(public_path($loaiYeuCau->BieuMau))) {
            unlink(public_path($loaiYeuCau->BieuMau));
        }

        $loaiYeuCau->delete();

        return redirect()->route('admin.loaiyeucau.index')->with('success', 'Đã xóa Loại yêu cầu thành công!');
    }
}
