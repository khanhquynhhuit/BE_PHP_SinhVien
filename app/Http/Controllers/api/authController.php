<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class authController extends Controller
{

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'MSSV' => ['required', 'string'],
            'Password' => ['required', 'string'],
        ], [
            'MSSV.required' => 'Vui lòng nhập tên đăng nhập.',
            'Password.required' => 'Vui lòng nhập mật khẩu.'
        ]);

        $data = $request->all();
        $result = AuthService::Login_Sinh_Vien($data);
        if ($result['success'] === true) {
            
            return response()->json([
                'message' => $result['message'],
                'user' => $result['data']
            ], 200);
        }       
        
        return response()->json([
            'message' => $result['message'],
            'user' => null
        ],401);
    }
}
