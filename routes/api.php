<?php

use App\Http\Controllers\api\authController;
use App\Http\Controllers\api\trangchuController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Web\AuthController;

// Route::post('/register-staff',[LoginController::class,'registerStaff']);

// Route::post('/login-giang-vien',[LoginController::class,'Login_giang_vien']);

use App\Http\Controllers\Api\ApiController;

Route::post('/sinhvien/login',[authController::class,'login']);

// API mới hỗ trợ Mobile App (HUIT Connect)
Route::get('/sinhvien/{mssv}/profile', [ApiController::class, 'getProfile']);
Route::post('/sinhvien/{mssv}/profile', [ApiController::class, 'updateProfile']);
Route::get('/sinhvien/{mssv}/requests', [ApiController::class, 'getRequests']);
Route::post('/sinhvien/{mssv}/requests', [ApiController::class, 'storeRequest']);
Route::put('/sinhvien/{mssv}/requests/{id}/cancel', [ApiController::class, 'cancelRequest']);
Route::get('/faculties', [ApiController::class, 'getFaculties']);
Route::get('/sinhvien/{mssv}/notifications', [ApiController::class, 'getNotifications']);
Route::delete('/sinhvien/{mssv}/notifications/{id}', [ApiController::class, 'deleteNotification']);
Route::get('/request-types', [ApiController::class, 'getRequestTypes']);

Route::get('/test-db', function() { return \App\Models\SinhVien::first(); });
