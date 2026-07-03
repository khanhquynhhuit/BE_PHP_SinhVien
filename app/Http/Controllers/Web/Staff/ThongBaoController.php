<?php

namespace App\Http\Controllers\Web\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ThongBao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ThongBaoController extends Controller
{
    public function index()
    {
        $notifications = ThongBao::with('nhanVien')->orderBy('NgayDang', 'desc')->get();
        return view('staff.notifications.index', compact('notifications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'TieuDe' => 'required|string|max:255',
            'NoiDung' => 'required',
            'LoaiTB' => 'required|string|max:50',
        ]);

        $thongBao = new ThongBao();
        // Generate a random ID for MaTB e.g. TB123456
        $thongBao->MaTB = 'TB' . strtoupper(Str::random(6));
        $thongBao->TieuDe = $request->TieuDe;
        $thongBao->NoiDung = $request->NoiDung;
        $thongBao->LoaiTB = $request->LoaiTB;
        $thongBao->MaNV = Auth::guard('staff')->user()->MaNV;
        $thongBao->NgayDang = now();

        $thongBao->save();

        return redirect()->route('staff.notifications.index')->with('success', 'Đã thêm thông báo mới thành công!');
    }

    public function destroy($id)
    {
        $thongBao = ThongBao::findOrFail($id);
        $thongBao->delete();

        return redirect()->route('staff.notifications.index')->with('success', 'Đã xóa thông báo thành công!');
    }
}
