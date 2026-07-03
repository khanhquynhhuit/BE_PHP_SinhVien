@extends('staff.layouts.main')

@section('title', 'Bảng điều khiển')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-dark mb-1">Bảng điều khiển Phòng ban</h4>
    <p class="text-muted small">Thống kê yêu cầu sinh viên gửi đến {{ auth()->guard('staff')->user()->phongBan->TenPhong ?? 'bạn' }}.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100" style="background-color: #1a1a1a; color: white;">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="text-white-50 mb-0 fw-medium">Tổng yêu cầu</h6>
                    <div class="bg-white bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-folder2-open fs-5 text-white"></i>
                    </div>
                </div>
                <h2 class="fw-bold mb-0 display-6">{{ number_format($stats['total']) }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border border-dark shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="text-secondary mb-0 fw-medium">Chờ tiếp nhận</h6>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-hourglass-split fs-5 text-danger"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-danger mb-0 display-6">{{ number_format($stats['pending']) }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border border-dark shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="text-secondary mb-0 fw-medium">Đang xử lý</h6>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-arrow-repeat fs-5 text-primary"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-primary mb-0 display-6">{{ number_format($stats['processing']) }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border border-dark shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="text-secondary mb-0 fw-medium">Đã hoàn thành</h6>
                    <div class="bg-success bg-opacity-10 rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="bi bi-check2-circle fs-5 text-success"></i>
                    </div>
                </div>
                <h2 class="fw-bold text-success mb-0 display-6">{{ number_format($stats['completed']) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-dark">5 Yêu cầu mới nhất</h6>
        <a href="{{ route('staff.requests.index') }}" class="btn btn-sm btn-light border text-dark">Xem tất cả</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted" style="font-size: 0.8rem;">
                    <tr>
                        <th class="ps-4 py-3">Mã YC</th>
                        <th>Sinh viên</th>
                        <th>Loại yêu cầu</th>
                        <th>Trạng thái hiện tại</th>
                        <th class="text-end pe-4">Thao tác</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.9rem;">
                    @forelse($recent_requests as $yc)
                    @php
                        $lastStatus = $yc->lichSuTrangThais->sortByDesc('NgayCapNhat')->first();
                        $statusText = $lastStatus ? $lastStatus->TrangThai : 'Chờ tiếp nhận';
                    @endphp
                    <tr>
                        <td class="ps-4 py-3 fw-medium">#{{ $yc->MaYeuCau }}</td>
                        <td>{{ $yc->sinhVien->HoTen }} ({{ $yc->MSSV }})</td>
                        <td>{{ $yc->loaiYeuCau->TenLoai }}</td>
                        <td>
                            @if($statusText == 'Chờ tiếp nhận')
                                <span class="badge bg-danger">Chờ tiếp nhận</span>
                            @elseif($statusText == 'Đang xử lý')
                                <span class="badge bg-primary">Đang xử lý</span>
                            @elseif($statusText == 'Hoàn thành')
                                <span class="badge bg-success">Hoàn thành</span>
                            @elseif($statusText == 'Từ chối')
                                <span class="badge bg-secondary">Từ chối</span>
                            @else
                                <span class="badge bg-light text-dark border">{{ $statusText }}</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('staff.requests.show', $yc->MaYeuCau) }}" class="btn btn-sm btn-dark">Chi tiết</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Chưa có yêu cầu nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
