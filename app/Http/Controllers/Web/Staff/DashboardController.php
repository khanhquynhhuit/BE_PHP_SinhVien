<?php

namespace App\Http\Controllers\Web\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\YeuCau;
use App\Models\LoaiYeuCau;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $staff = Auth::guard('staff')->user();
        
        if (!$staff->MaPhong) {
            $stats = [
                'total' => 0,
                'pending' => 0,
                'processing' => 0,
                'completed' => 0
            ];
            $recent_requests = collect();
            return view('staff.dashboard.index', compact('stats', 'recent_requests'));
        }

 
        $query = YeuCau::whereHas('loaiYeuCau', function ($q) use ($staff) {
            $q->where('MaPhong', $staff->MaPhong);
        });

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

        $recent_requests = $query->with(['sinhVien', 'loaiYeuCau'])
                                ->orderBy('MaYeuCau', 'desc')
                                ->take(5)
                                ->get();

        return view('staff.dashboard.index', compact('stats', 'recent_requests'));
    }
}
