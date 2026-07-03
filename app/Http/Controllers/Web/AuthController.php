<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        // Nếu đã đăng nhập thì tự động chuyển hướng
        if (Auth::guard('student')->check()) {
            return redirect()->route('student.dashboard');
        }
        if (Auth::guard('staff')->check()) {
            $role = Auth::guard('staff')->user()->Role;
            return $role === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('staff.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'password.required' => 'Vui lòng nhập mật khẩu.'
        ]);

        $username = $credentials['username'];
        $password = $credentials['password'];
        $remember = $request->boolean('remember');

        // 1. Thử đăng nhập với tư cách Sinh Viên (Bảng SinhVien - cột MSSV)
        if (Auth::guard('student')->attempt(['MSSV' => $username, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            return redirect()->route('student.dashboard');
        }

        // 2. Thử đăng nhập với tư cách Nhân Viên / Giảng Viên / Admin (Bảng NhanVienTruong - cột MaNV)
        if (Auth::guard('staff')->attempt(['MaNV' => $username, 'password' => $password], $remember)) {
            $request->session()->regenerate();
            $role = Auth::guard('staff')->user()->Role;
            
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('staff.dashboard');
        }

        // Nếu thất bại
        return back()->withErrors([
            'username' => 'Tên đăng nhập hoặc mật khẩu không chính xác.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        Auth::guard('staff')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
