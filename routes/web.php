<?php

use App\Http\Controllers\Web\AuthController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Web\Admin\DashboardController;
use App\Http\Controllers\Web\Admin\StudentController;

use App\Http\Controllers\Web\Admin\KhoaController;
use App\Http\Controllers\Web\Admin\PhongBanController;
use App\Http\Controllers\Web\Admin\NganhController;
use App\Http\Controllers\Web\Admin\MonHocController;
use App\Http\Controllers\Web\Admin\LopHanhChinhController;

use App\Http\Controllers\Web\Admin\StaffController;
use App\Http\Controllers\Web\Admin\LoaiYeuCauController;
use App\Http\Controllers\Web\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Web\Staff\ProfileController as StaffProfileController;
use App\Http\Controllers\Web\Student\ProfileController as StudentProfileController;

// Các Route Đăng nhập Web
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
// Áp dụng Rate Limiting throttle:5,1 (5 requests / phút) cho bảo mật
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:5,1');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth:student')->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Web\Student\DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [StudentProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');

    // Yêu cầu cá nhân
    Route::get('/requests', [\App\Http\Controllers\Web\Student\RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/create', [\App\Http\Controllers\Web\Student\RequestController::class, 'create'])->name('requests.create');
    Route::post('/requests', [\App\Http\Controllers\Web\Student\RequestController::class, 'store'])->name('requests.store');
    Route::get('/requests/{id}', [\App\Http\Controllers\Web\Student\RequestController::class, 'show'])->name('requests.show');
});

Route::middleware(['auth:staff'])->prefix('staff')->name('staff.')->group(function () {
    // Staff/Lecturer routes
    Route::get('/dashboard', [\App\Http\Controllers\Web\Staff\DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [StaffProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [StaffProfileController::class, 'update'])->name('profile.update');

    // Quản lý yêu cầu sinh viên
    Route::get('/requests', [\App\Http\Controllers\Web\Staff\RequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{id}', [\App\Http\Controllers\Web\Staff\RequestController::class, 'show'])->name('requests.show');
    Route::post('/requests/{id}/status', [\App\Http\Controllers\Web\Staff\RequestController::class, 'updateStatus'])->name('requests.updateStatus');

    // Quản lý Lớp của Giảng viên
    Route::get('/classes', [\App\Http\Controllers\Web\Staff\ClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/hanh-chinh/{id}', [\App\Http\Controllers\Web\Staff\ClassController::class, 'showHanhChinh'])->name('classes.show_hanhchinh');


    // Quản lý Thông báo
    Route::get('/notifications', [\App\Http\Controllers\Web\Staff\ThongBaoController::class, 'index'])->name('notifications.index');
    Route::post('/notifications', [\App\Http\Controllers\Web\Staff\ThongBaoController::class, 'store'])->name('notifications.store');
    Route::delete('/notifications/{id}', [\App\Http\Controllers\Web\Staff\ThongBaoController::class, 'destroy'])->name('notifications.destroy');
});

Route::middleware('auth:staff')->group(function () {
    // Nhóm admin riêng biệt
    Route::prefix('admin')->name('admin.')->group(function() {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // Profile
        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

        //ajax search
        // Route::get('staffs', [StudentController::class, 'ajaxSearch'])->name('staffs.ajax-search');



        // Quản lý sinh viên & nhân viên
        Route::resource('students', StudentController::class);
        Route::resource('staffs', StaffController::class);
        
        // Quản lý danh mục
        Route::resource('khoa', KhoaController::class);
        Route::resource('phongban', PhongBanController::class);
        Route::resource('nganh', NganhController::class);
        Route::resource('monhoc', MonHocController::class);
        Route::resource('lophc', LopHanhChinhController::class);

        Route::resource('loaiyeucau', LoaiYeuCauController::class);
    });
});

Route::get('/', function () {
    return redirect()->route('login');
});
