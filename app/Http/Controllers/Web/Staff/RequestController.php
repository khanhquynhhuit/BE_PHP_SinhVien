<?php

namespace App\Http\Controllers\Web\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\YeuCau;
use App\Models\LichSuTrangThai;
use App\Models\ThongBao;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $staff = Auth::guard('staff')->user();
        
        if (!$staff->MaPhong) {
            $requests = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15, 1, [
                'path' => $request->url(),
                'query' => $request->query(),
            ]);
            return view('staff.requests.index', compact('requests'));
        }

        $search = $request->get('search');
        $status = $request->get('status');

        $query = YeuCau::with(['sinhVien', 'loaiYeuCau', 'lichSuTrangThais' => function($q) {
            $q->orderBy('NgayCapNhat', 'desc');
        }])->whereHas('loaiYeuCau', function ($q) use ($staff) {
            $q->where('MaPhong', $staff->MaPhong);
        });

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('MSSV', 'like', "%{$search}%")
                  ->orWhere('MaYeuCau', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where(function($q) use ($status) {
                if ($status == 'pending') {
                    $q->whereDoesntHave('lichSuTrangThais')
                      ->orWhereHas('lichSuTrangThais', function ($subQ) {
                          $subQ->where('TrangThai', 'Chờ tiếp nhận')
                               ->whereRaw('NgayCapNhat = (select max(NgayCapNhat) from LichSuTrangThai as ls where ls.MaYeuCau = LichSuTrangThai.MaYeuCau)');
                      });
                } elseif ($status == 'processing') {
                    $q->whereHas('lichSuTrangThais', function ($subQ) {
                        $subQ->where('TrangThai', 'Đang xử lý')
                             ->whereRaw('NgayCapNhat = (select max(NgayCapNhat) from LichSuTrangThai as ls where ls.MaYeuCau = LichSuTrangThai.MaYeuCau)');
                    });
                } elseif ($status == 'completed') {
                    $q->whereHas('lichSuTrangThais', function ($subQ) {
                        $subQ->whereIn('TrangThai', ['Hoàn thành', 'Từ chối'])
                             ->whereRaw('NgayCapNhat = (select max(NgayCapNhat) from LichSuTrangThai as ls where ls.MaYeuCau = LichSuTrangThai.MaYeuCau)');
                    });
                }
            });
        }

        $requests = $query->orderBy('MaYeuCau', 'desc')->paginate(15);
        return view('staff.requests.index', compact('requests', 'search', 'status'));
    }

    public function show($id)
    {
        $staff = Auth::guard('staff')->user();
        
        $yeucau = YeuCau::with(['sinhVien.lopHanhChinh.nganh', 'loaiYeuCau', 'lichSuTrangThais' => function($q) {
            $q->orderBy('NgayCapNhat', 'desc');
        }, 'nhanVien'])->findOrFail($id);

        // Đảm bảo yêu cầu này thuộc phòng ban của nhân viên
        if ($yeucau->loaiYeuCau->MaPhong != $staff->MaPhong) {
            abort(403, 'Bạn không có quyền truy cập yêu cầu này.');
        }

        return view('staff.requests.show', compact('yeucau'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'TrangThai' => 'required|string|in:Đang xử lý,Hoàn thành,Từ chối',
            'LoiNhan' => 'required|string|max:500'
        ]);

        $staff = Auth::guard('staff')->user();
        $yeucau = YeuCau::findOrFail($id);

        if ($yeucau->loaiYeuCau->MaPhong != $staff->MaPhong) {
            abort(403, 'Unauthorized action.');
        }

        // Cập nhật người xử lý (nếu là lần đầu tiếp nhận)
        if (!$yeucau->MaNV) {
            $yeucau->MaNV = $staff->MaNV;
            $yeucau->save();
        }

        // Tạo lịch sử trạng thái mới
        $lichSu = LichSuTrangThai::create([
            'MaYeuCau' => $yeucau->MaYeuCau,
            'Title' => 'Cập nhật trạng thái thành: ' . $request->TrangThai . ' - Lời nhắn: ' . $request->LoiNhan,
            'TrangThai' => $request->TrangThai,
            'NgayCapNhat' => now()
        ]);

        // Tạo thông báo cho sinh viên
        ThongBao::create([
            'MaTB' => 'TB' . strtoupper(\Illuminate\Support\Str::random(6)),
            'TieuDe' => 'Cập nhật trạng thái yêu cầu #' . $yeucau->MaYeuCau,
            'NoiDung' => "Yêu cầu của bạn đã được cập nhật trạng thái thành: <b>" . $request->TrangThai ."\n". "</b><br>Lời nhắn từ nhân viên: " . htmlspecialchars($request->LoiNhan),
            'LoaiTB' => 'Hệ thống',
            'MaNV' => $staff->MaNV,
            'MSSV' => $yeucau->MSSV
        ]);
        
        // này là AJAX nè nhaaaaaaaa
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã cập nhật trạng thái yêu cầu!',
                'newStatus' => $request->TrangThai,
                'timestamp' => date('d/m/Y H:i', strtotime($lichSu->NgayCapNhat)),
                'isClosed' => in_array($request->TrangThai, ['Hoàn thành', 'Từ chối'])
            ]);
        }

        return redirect()->route('staff.requests.show', $id)->with('success', 'Đã cập nhật trạng thái yêu cầu!');
    }
}
