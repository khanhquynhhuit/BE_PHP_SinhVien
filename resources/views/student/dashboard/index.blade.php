@extends('student.layouts.main')

@section('title', 'Trang cá nhân')

@section('content')
<div class="row g-4 mb-5">
    <!-- Thông tin cá nhân -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="bg-dark text-white p-4 text-center position-relative">
                <div class="position-absolute top-0 end-0 p-3">
                    <i class="bi bi-patch-check-fill text-info fs-4"></i>
                </div>
                <!-- <div class="bg-white text-dark rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow" style="width: 80px; height: 80px;">
                    <i class="bi bi-person-fill fs-1"></i>

                </div> -->
                <div class="mb-3">
                    <img src="{{ url($student->Avatar ?? 'uploads/requests/0000000000.jpg') }}" alt="Avatar" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                </div>
                <h5 class="fw-bold mb-1">{{ $student->HoTen }}</h5>
                <p class="mb-0 text-white-50">{{ $student->MSSV }}</p>
            </div>
            <div class="card-body p-4 bg-white">
                <ul class="list-unstyled mb-0">
                    <li class="mb-3 d-flex justify-content-between align-items-center border-bottom pb-2">
                        <span class="text-muted small"><i class="bi bi-bookmark me-2"></i>Lớp:</span>
                        <span class="fw-medium">{{ $student->lopHanhChinh->TenLopHC ?? 'Chưa cập nhật' }}</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between align-items-center border-bottom pb-2">
                        <span class="text-muted small"><i class="bi bi-building me-2"></i>Ngành:</span>
                        <span class="fw-medium text-end">{{ $student->lopHanhChinh->nganh->TenNganh ?? 'Chưa cập nhật' }}</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between align-items-center border-bottom pb-2">
                        <span class="text-muted small"><i class="bi bi-envelope me-2"></i>Email:</span>
                        <span class="fw-medium">{{ $student->Email ?? 'Chưa cập nhật' }}</span>
                    </li>
                    <li class="mb-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted small"><i class="bi bi-telephone me-2"></i>SĐT:</span>
                        <span class="fw-medium">{{ $student->SDT ?? 'Chưa cập nhật' }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Thống kê & Bảng tin -->
    <div class="col-lg-8">
        <div class="row g-3 mb-4">
            <div class="col-sm-6">
                <div class="card border border-dark bg-white shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="bg-light rounded-circle p-3 me-3">
                            <i class="bi bi-file-earmark-text fs-3 text-dark"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1 fw-medium">Tổng yêu cầu đã gửi</h6>
                            <h3 class="fw-bold mb-0 text-dark">{{ number_format($stats['total']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6">
                <div class="card border-0 bg-dark text-white shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 d-flex align-items-center">
                        <div class="bg-white bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="bi bi-hourglass-split fs-3 text-white"></i>
                        </div>
                        <div>
                            <h6 class="text-white-50 mb-1 fw-medium">Đang xử lý / Chờ</h6>
                            <h3 class="fw-bold mb-0">{{ number_format($stats['pending'] + $stats['processing']) }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark">Lịch sử yêu cầu gần đây</h6>
                <a href="{{ route('student.requests.index') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush rounded-bottom-4">
                    @forelse($recent_requests as $yc)
                    @php
                    $lastStatus = $yc->lichSuTrangThais->first()->TrangThai ?? 'Chờ tiếp nhận';
                    @endphp
                    <a href="{{ route('student.requests.show', $yc->MaYeuCau) }}" class="list-group-item list-group-item-action p-4 border-bottom">
                        <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-dark">#{{ $yc->MaYeuCau }} - {{ $yc->loaiYeuCau->TenLoai }}</h6>
                            <small class="text-muted">{{ $yc->lichSuTrangThais->first() ? date('d/m/Y', strtotime($yc->lichSuTrangThais->first()->NgayCapNhat)) : 'Mới gửi' }}</small>
                        </div>
                        <p class="mb-2 text-muted small text-truncate" style="max-width: 90%;">{{ $yc->NoiDung }}</p>
                        <div class="d-flex align-items-center">
                            @if($lastStatus == 'Chờ tiếp nhận')
                            <span class="badge bg-danger">Chờ tiếp nhận</span>
                            @elseif($lastStatus == 'Đang xử lý')
                            <span class="badge bg-primary">Đang xử lý</span>
                            @elseif($lastStatus == 'Hoàn thành')
                            <span class="badge bg-success">Hoàn thành</span>
                            @elseif($lastStatus == 'Từ chối')
                            <span class="badge bg-secondary">Từ chối</span>
                            @endif
                            @if($yc->file_dinh_kem)
                            <span class="ms-3 text-muted small"><i class="bi bi-paperclip"></i> Có đính kèm</span>
                            @endif
                        </div>
                    </a>
                    @empty
                    <div class="p-5 text-center text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2 text-light"></i>
                        Bạn chưa gửi yêu cầu nào. <br>
                        <a href="{{ route('student.requests.create') }}" class="btn btn-sm btn-dark mt-3">Gửi yêu cầu ngay</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection