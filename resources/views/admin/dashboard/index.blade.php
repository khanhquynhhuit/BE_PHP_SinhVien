@extends('admin.layouts.main')

@section('title', 'Tổng Quan Dashboard')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">Tổng quan hệ thống</h4>
    <p class="text-muted small">Xin chào, {{ auth()->guard('staff')->user()->HoTen }}! Dưới đây là thống kê hiện tại.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #1a1a1a; color: white;">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="text-white-50 mb-0 fw-medium">Tổng Sinh Viên</h6>
                    <div class="bg-white bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-mortarboard fs-5 text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-0 display-6">{{ number_format($stats['total_students']) }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border border-dark shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="text-secondary mb-0 fw-medium">Cán Bộ & Giảng Viên</h6>
                    <div class="bg-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-person-badge fs-5 text-dark"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-0 display-6">{{ number_format($stats['total_staffs']) }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border border-dark shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="text-secondary mb-0 fw-medium">Lớp Hành Chính</h6>
                    <div class="bg-light rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-people fs-5 text-dark"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-dark mb-0 display-6">{{ number_format($stats['total_lophc']) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">Sinh viên mới thêm gần đây</h6>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-light border text-dark">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted" style="font-size: 0.8rem;">
                            <tr>
                                <th class="ps-4 py-3">MSSV</th>
                                <th>Họ Tên</th>
                                <th>Giới tính</th>
                                <th>Lớp HC</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 0.9rem;">
                            @forelse($recent_students as $sv)
                            <tr>
                                <td class="ps-4 py-3 fw-medium">{{ $sv->MSSV }}</td>
                                <td>{{ $sv->HoTen }}</td>
                                <td>{{ $sv->GioiTinh }}</td>
                                <td>{{ $sv->lopHanhChinh->TenLopHC ?? 'Chưa phân lớp' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Chưa có sinh viên nào.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border border-dark bg-dark text-white h-100 rounded-4">
            <div class="card-body p-4 text-center d-flex flex-column justify-content-center">
                <i class="bi bi-hdd-network display-1 mb-3 text-white-50"></i>
                <h4 class="fw-bold">Hệ Thống Ổn Định</h4>
                <p class="text-white-50 small mb-4">Các dịch vụ đang hoạt động bình thường. Có <strong>{{ $stats['total_nganh'] }}</strong> chuyên ngành đào tạo đang được thiết lập.</p>
                <a href="{{ route('admin.khoa.index') }}" class="btn btn-light rounded-pill px-4 fw-medium text-dark">Quản lý Cấu trúc</a>
            </div>
        </div>
    </div>
</div>
@endsection
