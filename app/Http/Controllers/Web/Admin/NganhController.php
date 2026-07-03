<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Nganh;
use App\Models\Khoa;

class NganhController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = Nganh::with('khoa');
        if ($search) {
            $query->where('MaNganh', 'like', "%{$search}%")
                  ->orWhere('TenNganh', 'like', "%{$search}%");
        }

        $nganhs = $query->paginate(15);
        return view('admin.nganh.index', compact('nganhs', 'search'));
    }

    public function create()
    {
        $khoas = Khoa::all();
        return view('admin.nganh.create', compact('khoas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaNganh' => 'required|string|max:10|unique:Nganh,MaNganh',
            'TenNganh' => 'required|string|max:100',
            'MaKhoa' => 'required|exists:Khoa,MaKhoa',
        ]);

        Nganh::create($request->all());

        return redirect()->route('admin.nganh.index')->with('success', 'Thêm Ngành thành công!');
    }

    public function edit($id)
    {
        $nganh = Nganh::findOrFail($id);
        $khoas = Khoa::all();
        return view('admin.nganh.edit', compact('nganh', 'khoas'));
    }

    public function update(Request $request, $id)
    {
        $nganh = Nganh::findOrFail($id);
        
        $request->validate([
            'TenNganh' => 'required|string|max:100',
            'MaKhoa' => 'required|exists:Khoa,MaKhoa',
        ]);

        $nganh->update($request->except('MaNganh'));

        return redirect()->route('admin.nganh.index')->with('success', 'Cập nhật Ngành thành công!');
    }

    public function destroy($id)
    {
        $nganh = Nganh::findOrFail($id);
        $nganh->delete();

        return redirect()->route('admin.nganh.index')->with('success', 'Đã xóa Ngành thành công!');
    }
}
