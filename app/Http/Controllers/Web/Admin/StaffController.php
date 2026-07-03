<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NhanVienTruong;
use App\Models\PhongBan;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = NhanVienTruong::with('phongBan');
        if ($search) {
            $query->where('MaNV', 'like', "%{$search}%")
                  ->orWhere('HoTen', 'like', "%{$search}%");
        }

        $staffs = $query->paginate(15);
        return view('admin.staffs.index', compact('staffs', 'search'));
    }

    public function ajaxSearch(Request $request)
{
    $search = $request->search;

    $staffs = NhanVienTruong::with('phongBan')
        ->when($search, function ($query) use ($search) {
            $query->where('MaNV', 'like', "%{$search}%")
                  ->orWhere('HoTen', 'like', "%{$search}%");
        })
        ->get();

    return view('admin.staffs.partials.rows',
        compact('staffs'));
}

    public function create()
    {
        $phongbans = PhongBan::all();
        return view('admin.staffs.create', compact('phongbans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaNV' => 'required|string|max:10|unique:NhanVienTruong,MaNV',
            'HoTen' => 'required|string|max:100',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|string|max:10',
            'SDT' => 'nullable|string|max:20',
            'Email' => 'nullable|email|max:100',
            'DiaChi' => 'nullable|string|max:255',
            'MaPhong' => 'nullable|exists:PhongBan,MaPhong',
            'Role' => 'required|string|in:admin,giangvien,nhanvien',
            'Password' => 'nullable|string|min:6',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('Password', 'Avatar');
        $password = $request->filled('Password') ? $request->Password : $request->MaNV;
        $data['Password'] = Hash::make($password);

        if ($request->hasFile('Avatar')) {
            $file = $request->file('Avatar');
            $filename = time() . '_avatar_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $data['Avatar'] = 'uploads/requests/' . $filename;
        } else {
            $data['Avatar'] = 'uploads/requests/0000000000.jpg';
        }

        NhanVienTruong::create($data);

        return redirect()->route('admin.staffs.index')->with('success', 'Thêm Cán bộ/Giảng viên thành công!');
    }

    public function edit($id)
    {
        $staff = NhanVienTruong::findOrFail($id);
        $phongbans = PhongBan::all();
        return view('admin.staffs.edit', compact('staff', 'phongbans'));
    }

    public function update(Request $request, $id)
    {
        $staff = NhanVienTruong::findOrFail($id);

        $request->validate([
            'HoTen' => 'required|string|max:100',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|string|max:10',
            'SDT' => 'nullable|string|max:20',
            'Email' => 'nullable|email|max:100',
            'DiaChi' => 'nullable|string|max:255',
            'MaPhong' => 'nullable|exists:PhongBan,MaPhong',
            'Role' => 'required|string|in:admin,giangvien,nhanvien',
            'Password' => 'nullable|string|min:6',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('Password', 'MaNV', 'Avatar');
        
        if ($request->filled('Password')) {
            $data['Password'] = Hash::make($request->Password);
        }

        if ($request->hasFile('Avatar')) {
            $file = $request->file('Avatar');
            $filename = time() . '_avatar_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $data['Avatar'] = 'uploads/requests/' . $filename;
            
            if ($staff->Avatar && file_exists(public_path($staff->Avatar))) {
                @unlink(public_path($staff->Avatar));
            }
        }

        $staff->update($data);

        return redirect()->route('admin.staffs.index')->with('success', 'Cập nhật thông tin thành công!');
    }

    public function destroy($id)
    {
        $staff = NhanVienTruong::findOrFail($id);
        
        // Không cho phép xóa chính mình (nếu đang đăng nhập)
        if (auth()->guard('staff')->id() == $id) {
            return redirect()->route('admin.staffs.index')->with('error', 'Không thể xóa tài khoản đang đăng nhập!');
        }

        $staff->delete();

        return redirect()->route('admin.staffs.index')->with('success', 'Đã xóa Cán bộ/Giảng viên thành công!');
    }
}
