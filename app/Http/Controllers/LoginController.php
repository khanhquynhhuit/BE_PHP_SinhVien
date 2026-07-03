<?php

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function Login_giang_vien(Request $request) {
        $data = $request->all();

        $result = $this->authService->login_giang_vien($data);
        
        if ($result['success'] === false) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message']
            ],401);
        }

        return response()->json([
            'status' => 'success',
            'message' => $result['message'],
            'user' => $result['data']
        ],200);
    }

    public function registerStaff(Request $request)
    {
        $request->validate([
            'MaNV' => 'required',
            'HoTen' => 'required',
            'Email' => 'required|email',
            'Password' => 'required|min:6',
            'Role' => 'required'
        ]);

        return response()->json(
            $this->authService->Tao_Nhan_Vien($request->all())
        );
    }
}
