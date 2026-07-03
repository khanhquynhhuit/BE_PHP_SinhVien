<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\YeuCau;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();
        
        $query = YeuCau::where('MSSV', $student->MSSV);

        $stats = [
            'total' => (clone $query)->count(),
            'pending' => (clone $query)->whereDoesntHave('lichSuTrangThais', function($q) {
                $q->whereIn('TrangThai', ['Đang xử lý', 'Hoàn thành', 'Từ chối']);
            })->count(),
            'processing' => (clone $query)->whereHas('lichSuTrangThais', function($q) {
                $q->where('TrangThai', 'Đang xử lý');
            })->whereDoesntHave('lichSuTrangThais', function($q) {
                $q->whereIn('TrangThai', ['Hoàn thành', 'Từ chối']);
            })->count(),
            'completed' => (clone $query)->whereHas('lichSuTrangThais', function($q) {
                $q->whereIn('TrangThai', ['Hoàn thành', 'Từ chối']);
            })->count(),
        ];

        // Lấy 5 yêu cầu mới nhất của sinh viên
        $recent_requests = $query->with(['loaiYeuCau', 'lichSuTrangThais' => function($q) {
                                    $q->orderBy('NgayCapNhat', 'desc');
                                }])
                                ->orderBy('MaYeuCau', 'desc')
                                ->take(5)
                                ->get();

        return view('student.dashboard.index', compact('student', 'stats', 'recent_requests'));
    }
}
