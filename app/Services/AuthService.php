<?php

namespace App\Services;

use App\Models\NhanVienTruong;
use App\Models\SinhVien;
use Illuminate\Support\Facades\Hash;

class AuthService { 
    public function login_giang_vien(array $data) {
        $user = NhanVienTruong::query()->where('MaNV','=',$data['MaNV'])->first();
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'nhân viên không tồn tại'
            ];
        }
        
        if (!Hash::check($data['Password'], $user->Password)) {
            return [
                'success' => false,
                'message' => 'Sai mật khẩu'
            ];
        }
        return [
            'success' => true,
            'message' => 'Đăng nhập thành công',
            'data' => [
                'MaNV' => $user->MaNV,
                'HoTen' => $user->HoTen,
                'Role' => $user->Role
            ]
        ];
    }

    public function Tao_Nhan_Vien(array $data) {
        $exist = NhanVienTruong::query()->where('MaNV','=',$data['MaNV'])->first();
        if ($exist) {
            return [
                'success' => false,
                'message' => 'mã nhân viên đã tồn tại'
            ];
        }
        
        $email_exist = NhanVienTruong::query()->where('Email','=',$data['Email'])->first();

        if ($email_exist) {
            return [
                'success' => false,
                'message' => 'Email đã tồn tại'
            ];
        }
        
        $nhanvien = new NhanVienTruong();

        $nhanvien->MaNV = $data['MaNV'];
        $nhanvien->HoTen = $data['HoTen'];
        $nhanvien->Email = $data['Email'];
        $nhanvien->Password = Hash::make($data['Password']);
        $nhanvien->Role = $data['Role'];
        $nhanvien->MaKhoa = $data['MaKhoa'] ?? null;
        $nhanvien->MaPhong = $data['MaPhong'] ?? null;

        $nhanvien->save();

        return [
            'success' => true,
            'message' => 'tạo tài khoản thành công'
        ];
    }


    public function TaoSinhVien(array $data) { 
        $exist = SinhVien::query()->where('MSSV','=',$data['MSSV'])->first();

        if ($exist) {
            return [
                'success' => false,
                'message' => 'mã sinh viên đã tồn tại'
            ];
        }

        $email_exist = SinhVien::query()->where('Email','=',$data['Email'])->first();

        if ($email_exist) {
            return [
                'success' => false,
                'message' => 'Email đã tồn tại'
            ];
        }
        
        $nhanvien = new SinhVien();

        $nhanvien->MaNV = $data['MaSV'];
        $nhanvien->HoTen = $data['HoTen'];
        $nhanvien->Email = $data['Email'];
        $nhanvien->Password = Hash::make($data['Password']);
        $nhanvien->lopHanhChinh = $data['MaLHP'];


        $nhanvien->save();

        return [
            'success' => true,
            'message' => 'tạo tài khoản thành công'
        ];
    }

    static public function Login_Sinh_Vien(array $data) {
        $user = SinhVien::query()->where('MSSV','=',$data['MSSV'])->first();
        
        if (!$user) {
            return [
                'success' => false,
                'message' => 'nhân viên không tồn tại'
            ];
        }
        
        if (!Hash::check($data['Password'], $user->Password)) {
            return [
                'success' => false,
                'message' => 'Sai mật khẩu'
            ];
        }
        return [
            'success' => true,
            'message' => 'Đăng nhập thành công',
            'data' => [
                'MSSV' => $user->MSSV,
                'HoTen' => $user->HoTen
            ]
        ];
    }
}