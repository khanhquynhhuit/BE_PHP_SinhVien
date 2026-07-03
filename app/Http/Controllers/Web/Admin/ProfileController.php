<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\NhanVienTruong;

class ProfileController extends Controller
{
    public function index()
    {
        $admin = Auth::guard('staff')->user();
        return view('admin.profile.index', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::guard('staff')->user();

        $request->validate([
            'Email' => 'nullable|email|max:100',
            'SDT' => 'nullable|string|max:20',
            'Avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'Password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = $request->only(['Email', 'SDT']);

        if ($request->filled('Password')) {
            $data['Password'] = Hash::make($request->Password);
        }

        if ($request->hasFile('Avatar')) {
            $file = $request->file('Avatar');
            $filename = time() . '_avatar_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $data['Avatar'] = 'uploads/requests/' . $filename;
            
            if ($admin->Avatar && $admin->Avatar !== 'uploads/requests/0000000000.jpg' && file_exists(public_path($admin->Avatar))) {
                @unlink(public_path($admin->Avatar));
            }
        }

        // Must update via the model query or update method on the instance to trigger save
        NhanVienTruong::where('MaNV', $admin->MaNV)->update($data);

        return redirect()->route('admin.profile.index')->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }
}
