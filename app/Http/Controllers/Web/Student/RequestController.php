<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\YeuCau;
use App\Models\LoaiYeuCau;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index()
    {
        $student = Auth::guard('student')->user();
        $requests = YeuCau::with(['loaiYeuCau', 'lichSuTrangThais' => function($q) {
            $q->orderBy('NgayCapNhat', 'desc');
        }])
        ->where('MSSV', $student->MSSV)
        ->orderBy('MaYeuCau', 'desc')
        ->paginate(10);

        return view('student.requests.index', compact('requests'));
    }

    public function create()
    {
        $loaiYeuCaus = LoaiYeuCau::all();
        return view('student.requests.create', compact('loaiYeuCaus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'MaLoai' => 'required|exists:LoaiYeuCau,MaLoai',
            'NoiDung' => 'required|string',
            'file_dinh_kem' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048' // max 2MB
        ]);

        $student = Auth::guard('student')->user();
        
        // Tạo mã yêu cầu ngẫu nhiên duy nhất (tối đa 10 ký tự để vừa với CSDL)
        $maYeuCau = 'YC' . strtoupper(\Illuminate\Support\Str::random(6));

        $filePath = null;
        if ($request->hasFile('file_dinh_kem')) {
            $file = $request->file('file_dinh_kem');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/requests'), $filename);
            $filePath = 'uploads/requests/' . $filename;
        }

        YeuCau::create([
            'MaYeuCau' => $maYeuCau,
            'NoiDung' => $request->NoiDung,
            'MaLoai' => $request->MaLoai,
            'file_dinh_kem' => $filePath,
            'MSSV' => $student->MSSV
        ]);

        return redirect()->route('student.requests.index')->with('success', 'Đã gửi yêu cầu thành công. Vui lòng chờ phản hồi từ Phòng ban.');
    }

    public function show($id)
    {
        $student = Auth::guard('student')->user();
        
        $yeucau = YeuCau::with(['loaiYeuCau', 'nhanVien', 'lichSuTrangThais' => function($q) {
            $q->orderBy('NgayCapNhat', 'desc');
        }])
        ->where('MSSV', $student->MSSV)
        ->where('MaYeuCau', $id)
        ->firstOrFail();

        return view('student.requests.show', compact('yeucau'));
    }
}
