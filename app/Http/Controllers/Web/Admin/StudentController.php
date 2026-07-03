<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SinhVien;
use App\Models\LopHanhChinh;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        $query = SinhVien::with('lopHanhChinh');
        
        if ($search) {
            $query->where('MSSV', 'like', "%{$search}%")
                  ->orWhere('HoTen', 'like', "%{$search}%");
        }

        $students = $query->paginate(15);
                // này là AJAX nè nhaaaaaaaa

        if ($request->ajax()) {
            return view('admin.students._table_body', compact('students'))->render();
        }

        return view('admin.students.index', compact('students', 'search'));
    }

    public function create()
    {
        $lops = LopHanhChinh::all();
        return view('admin.students.create', compact('lops'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MSSV' => 'required|string|max:10|unique:SinhVien,MSSV',
            'HoTen' => 'required|string|max:100',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|string|max:10',
            'SDT' => 'nullable|string|max:20',
            'Email' => 'nullable|email|max:100',
            'DiaChi' => 'nullable|string|max:255',
            'MaLopHC' => 'nullable|exists:LopHanhChinh,MaLopHC',
            'Password' => 'nullable|string|min:6',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('Password', 'Avatar');
        // Mặc định mật khẩu là MSSV nếu không nhập
        $password = $request->filled('Password') ? $request->Password : $request->MSSV;
        $data['Password'] = Hash::make($password);

        if ($request->hasFile('Avatar')) {
            $file = $request->file('Avatar');
            $filename = time() . '_avatar_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $data['Avatar'] = 'uploads/requests/' . $filename;
        } else {
            $data['Avatar'] = 'uploads/requests/0000000000.jpg';
        }

        SinhVien::create($data);

        return redirect()->route('admin.students.index')->with('success', 'Đã thêm sinh viên thành công!');
    }

    public function edit($id)
    {
        $student = SinhVien::findOrFail($id);
        $lops = LopHanhChinh::all();
        return view('admin.students.edit', compact('student', 'lops'));
    }

    public function update(Request $request, $id)
    {
        $student = SinhVien::findOrFail($id);

        $request->validate([
            'HoTen' => 'required|string|max:100',
            'NgaySinh' => 'nullable|date',
            'GioiTinh' => 'nullable|string|max:10',
            'SDT' => 'nullable|string|max:20',
            'Email' => 'nullable|email|max:100',
            'DiaChi' => 'nullable|string|max:255',
            'MaLopHC' => 'nullable|exists:LopHanhChinh,MaLopHC',
            'Password' => 'nullable|string|min:6',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->except('Password', 'MSSV', 'Avatar');
        
        if ($request->filled('Password')) {
            $data['Password'] = Hash::make($request->Password);
        }

        if ($request->hasFile('Avatar')) {
            $file = $request->file('Avatar');
            $filename = time() . '_avatar_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $data['Avatar'] = 'uploads/requests/' . $filename;
            
            if ($student->Avatar && file_exists(public_path($student->Avatar))) {
                @unlink(public_path($student->Avatar));
            }
        }

        $student->update($data);

        return redirect()->route('admin.students.index')->with('success', 'Cập nhật sinh viên thành công!');
    }

    public function destroy($id)
    {
        $student = SinhVien::findOrFail($id);
        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Đã xóa sinh viên thành công!');
    }
}
