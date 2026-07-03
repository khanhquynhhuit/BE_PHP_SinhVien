<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\SinhVien;

class ProfileController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();
        return view('student.profile.index', compact('student'));
    }

    public function update(Request $request)
    {
        $student = Auth::guard('student')->user();

        $request->validate([
            'Email' => 'nullable|email|max:100',
            'SDT' => 'nullable|string|max:20',
            'DiaChi' => 'nullable|string|max:255',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'Password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = $request->only(['Email', 'SDT', 'DiaChi']);

        if ($request->filled('Password')) {
            $data['Password'] = Hash::make($request->Password);
        }

        if ($request->hasFile('Avatar')) {
            $file = $request->file('Avatar');
            $filename = time() . '_avatar_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $data['Avatar'] = 'uploads/requests/' . $filename;
            
            if ($student->Avatar && $student->Avatar !== 'uploads/requests/0000000000.jpg' && file_exists(public_path($student->Avatar))) {
                @unlink(public_path($student->Avatar));
            }
        }

        SinhVien::where('MSSV', $student->MSSV)->update($data);

        return redirect()->route('student.profile.index')->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }
}
