<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SinhVien;
use App\Models\YeuCau;
use App\Models\Khoa;
use App\Models\PhongBan;
use App\Models\ThongBao;
use App\Models\LoaiYeuCau;
use App\Models\LichSuTrangThai;

class ApiController extends Controller
{
    public function getProfile($mssv)
    {
        $sv = SinhVien::with(['lopHanhChinh.nganh.khoa'])->where('MSSV', $mssv)->first();
        if (!$sv) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sinh viên'], 404);
        }

        // Tự động suy ra khóa học từ MSSV (VD: 2001 -> Khóa 20)
        
        $prefix = substr($sv->MSSV, 0, 2);
        $course = "Khóa " . $prefix;

        $avatarPath = $sv->Avatar && file_exists(public_path($sv->Avatar)) ? public_path($sv->Avatar) : public_path('uploads/requests/0000000000.jpg');
        $avatarBase64 = null;
        if (file_exists($avatarPath)) {
            $avatarBase64 = base64_encode(file_get_contents($avatarPath));
        }

        return response()->json([
            'success' => true,
            'data' => [
                'avatar' => $sv->Avatar ? url($sv->Avatar) : url('uploads/requests/0000000000.jpg'),
                'avatar_base64' => $avatarBase64,
                'academic' => [
                    'status' => 'Đang học',
                    'className' => $sv->lopHanhChinh?->TenLopHC ?? 'Chưa cập nhật',
                    'educationType' => 'Đại học chính quy',
                    'course' => $course ?? 'Chưa cập nhật',
                    'major' => $sv->lopHanhChinh?->nganh?->TenNganh ?? 'Chưa cập nhật',
                    'specialization' => $sv->lopHanhChinh?->nganh?->TenNganh ?? 'Chưa cập nhật'
                ],
                'personal' => [
                    'fullName' => $sv->HoTen ?? 'Chưa cập nhật',
                    'mssv' => $sv->MSSV ?? 'Chưa cập nhật',
                    'dob' => $sv->NgaySinh ? date('d/m/Y', strtotime($sv->NgaySinh)) : 'Chưa cập nhật',
                    'gender' => $sv->GioiTinh ?? 'Chưa cập nhật',
                    'pob' => $sv->DiaChi ?? 'Chưa cập nhật',
                    'phone' => $sv->SDT ?? 'Chưa cập nhật',
                    'email' => $sv->Email ?? 'Chưa cập nhật'
                ]
            ]
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function getRequests($mssv)
    {
        $yeuCaus = YeuCau::with(['lichSuTrangThais', 'loaiYeuCau'])->where('MSSV', $mssv)->get();
        
        $dangXuLy = 0; 
        $hoanThanh = 0; 
        $tuChoi = 0; 
        $choXuLy = 0;
        $requestsList = [];

        foreach ($yeuCaus as $yc) {
            $trangthaimoinhat = $yc->lichSuTrangThais()->orderBy('NgayCapNhat', 'desc')->first();
            $statusStr = $trangthaimoinhat ? $trangthaimoinhat->TrangThai : 'Chờ xử lý';
            
            if ($statusStr === 'Đang xử lý') {
                $dangXuLy++;
            } elseif ($statusStr === 'Hoàn thành') {
                $hoanThanh++;
            } elseif ($statusStr === 'Từ chối' || $statusStr === 'Hủy') {
                $tuChoi++;
            } else {
                $choXuLy++;
            }

            $requestsList[] = [
                'id' => (string)$yc->MaYeuCau,
                'title' => $yc->loaiYeuCau->TenLoai ?? 'Yêu cầu không xác định',
                'date' => $trangthaimoinhat ? date('d/m/Y', strtotime($trangthaimoinhat->NgayCapNhat)) : 'N/A',
                'status' => $statusStr
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $requestsList,
            'stats' => [
                'total' => $yeuCaus->count(),
                'processing' => $dangXuLy + $choXuLy,
                'completed' => $hoanThanh,
                'rejected' => $tuChoi
            ]
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function getFaculties()
    {
        $khoas = Khoa::all();
        $phongBans = PhongBan::all();
        $data = [];

        foreach ($khoas as $k) {
            $data[] = [
                'id' => (string)$k->MaKhoa,
                'name' => 'Văn phòng Khoa ' . $k->TenKhoa,
                'faculty' => $k->TenKhoa,
                'email' => strtolower($k->MaKhoa) . '@huit.edu.vn',
                'phone' => '028 3816 1673' // Mock phone
            ];
        }

        foreach ($phongBans as $p) {
            $data[] = [
                'id' => (string)$p->MaPhong,
                'name' => $p->TenPhong,
                'faculty' => 'Khối Phòng ban',
                'email' => strtolower($p->MaPhong) . '@huit.edu.vn',
                'phone' => '028 3816 1673'
            ];
        }

        return response()->json(['success' => true, 'data' => $data], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function getNotifications($mssv)
    {
        $notifications = ThongBao::whereNull('MSSV')
                                 ->orWhere('MSSV', $mssv)
                                 ->orderBy('NgayDang', 'desc')
                                 ->get();
        $data = [];

        foreach ($notifications as $n) {
            $data[] = [
                'id' => (string)$n->MaTB,
                'title' => $n->TieuDe,
                'date' => date('d/m/Y', strtotime($n->NgayDang)),
                'content' => strip_tags($n->NoiDung),
                'htmlContent' => $n->NoiDung,
                'type' => $n->LoaiTB,
                'isRead' => false
            ];
        }

        return response()->json(['success' => true, 'data' => $data], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function updateProfile(Request $request, $mssv)
    {
        $sv = SinhVien::where('MSSV', $mssv)->first();
        if (!$sv) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sinh viên'], 404);
        }

        $data = $request->only(['Email', 'SDT', 'DiaChi']);

        if ($request->filled('Password')) {
            $data['Password'] = \Illuminate\Support\Facades\Hash::make($request->Password);
        }

        if ($request->hasFile('Avatar')) {
            $file = $request->file('Avatar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Xóa ảnh cũ nếu không phải ảnh mặc định
            if ($sv->Avatar && !str_contains($sv->Avatar, '0000000000.jpg')) {
                $oldPath = public_path($sv->Avatar);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            
            $file->move(public_path('uploads/requests'), $fileName);
            $data['Avatar'] = 'uploads/requests/' . $fileName;
        }

        SinhVien::where('MSSV', $mssv)->update($data);

        $avatarBase64 = null;
        if (isset($data['Avatar']) && file_exists(public_path($data['Avatar']))) {
            $avatarBase64 = base64_encode(file_get_contents(public_path($data['Avatar'])));
        } elseif ($sv->Avatar && file_exists(public_path($sv->Avatar))) {
            $avatarBase64 = base64_encode(file_get_contents(public_path($sv->Avatar)));
        }

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thành công',
            'avatar' => isset($data['Avatar']) ? url($data['Avatar']) : null,
            'avatar_base64' => $avatarBase64
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function getRequestTypes()
    {
        $types = LoaiYeuCau::all();
        $data = [];
        foreach ($types as $t) {
            $data[] = [
                'id' => (string)$t->MaLoai,
                'name' => $t->TenLoai,
                'templateUrl' => $t->BieuMau ? url($t->BieuMau) : null,
            ];
        }
        return response()->json(['success' => true, 'data' => $data], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function storeRequest(Request $request, $mssv)
    {
        $sv = SinhVien::where('MSSV', $mssv)->first();
        if (!$sv) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy sinh viên'], 404);
        }

        $request->validate([
            'MaLoai' => 'required|exists:LoaiYeuCau,MaLoai',
            'NoiDung' => 'required|string',
            'file_dinh_kem' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048' // max 2MB
        ]);

        $maYeuCau = 'YC' . strtoupper(\Illuminate\Support\Str::random(6));

        $filePath = null;
        if ($request->hasFile('file_dinh_kem')) {
            $file = $request->file('file_dinh_kem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $filePath = 'uploads/requests/' . $filename;
        }

        $yc = YeuCau::create([
            'MaYeuCau' => $maYeuCau,
            'NoiDung' => $request->NoiDung,
            'MaLoai' => $request->MaLoai,
            'file_dinh_kem' => $filePath,
            'MSSV' => $mssv
        ]);

        LichSuTrangThai::create([
            'MaYeuCau' => $maYeuCau,
            'Title' => 'Gửi yêu cầu thành công',
            'TrangThai' => 'Chờ tiếp nhận',
            'NgayCapNhat' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tạo yêu cầu thành công',
            'data' => [
                'id' => $yc->MaYeuCau
            ]
        ], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function cancelRequest(Request $request, $mssv, $id)
    {
        $yeucau = YeuCau::where('MSSV', $mssv)->where('MaYeuCau', $id)->first();
        if (!$yeucau) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy yêu cầu'], 404);
        }

        $trangthai = LichSuTrangThai::where('MaYeuCau', $id)->orderBy('NgayCapNhat', 'desc')->first();
        if ($trangthai && $trangthai->TrangThai != 'Chờ xử lý') {
            return response()->json(['success' => false, 'message' => 'Chỉ có thể hủy yêu cầu khi đang ở trạng thái Chờ xử lý'], 400);
        }

        // Tạo lịch sử trạng thái mới là Hủy
        LichSuTrangThai::create([
            'MaYeuCau' => $id,
            'Title' => 'Sinh viên đã hủy yêu cầu',
            'TrangThai' => 'Hủy',
            'NgayCapNhat' => now()
        ]);

        return response()->json(['success' => true, 'message' => 'Đã hủy yêu cầu thành công'], 200, [], JSON_UNESCAPED_UNICODE);
    }

    public function deleteNotification(Request $request, $mssv, $id)
    {
        $notification = ThongBao::where('MaTB', $id)->first();
        
        if (!$notification) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy thông báo'], 404);
        }

        if ($notification->MSSV !== $mssv) {
            return response()->json(['success' => false, 'message' => 'Chỉ có thể xóa thông báo cá nhân của bạn'], 403);
        }

        $notification->delete();

        return response()->json(['success' => true, 'message' => 'Đã xóa thông báo'], 200, [], JSON_UNESCAPED_UNICODE);
    }
}
