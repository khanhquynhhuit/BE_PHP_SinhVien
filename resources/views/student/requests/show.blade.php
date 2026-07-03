@extends('student.layouts.main')

@section('title', 'Chi tiết Yêu cầu #' . $yeucau->MaYeuCau)

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('student.requests.index') }}" class="btn btn-light border text-dark me-3 rounded-circle" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h4 class="fw-bold text-dark mb-0">Chi tiết Yêu cầu #{{ $yeucau->MaYeuCau }}</h4>
        <p class="text-muted small mb-0">{{ $yeucau->loaiYeuCau->TenLoai }}</p>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold text-dark">Nội dung bạn đã gửi</h6>
            </div>
            <div class="card-body p-4">
                <div class="p-3 bg-light rounded border mb-4" style="white-space: pre-line;">{{ $yeucau->NoiDung }}</div>
                
                @if($yeucau->file_dinh_kem)
                <div>
                    <span class="text-muted small d-block mb-2">File đính kèm:</span>
                    <a href="{{ asset($yeucau->file_dinh_kem) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-3">
                        <i class="bi bi-file-earmark-arrow-down me-1"></i> Xem/Tải File Đính Kèm
                    </a>
                </div>
                @endif
            </div>
        </div>
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold text-dark">Người phụ trách xử lý</h6>
            </div>
            <div class="card-body p-4">
                @if($yeucau->nhanVien)
                <div class="d-flex align-items-center">
                    <div class="bg-dark rounded-circle d-flex align-items-center justify-content-center me-3 text-white" style="width: 50px; height: 50px;">
                        <i class="bi bi-person-badge fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">{{ $yeucau->nhanVien->HoTen }}</div>
                        <div class="text-muted small">Phòng ban: {{ $yeucau->nhanVien->phongBan->TenPhong ?? 'N/A' }}</div>
                        <div class="text-muted small">Email: {{ $yeucau->nhanVien->Email ?? 'N/A' }}</div>
                    </div>
                </div>
                @else
                <div class="text-center text-muted py-3">
                    <i class="bi bi-hourglass-split fs-3 d-block mb-2 text-light"></i>
                    Hồ sơ đang chờ được phân công cho chuyên viên xử lý.
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-dark shadow-sm rounded-4">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0 fw-bold">Tiến trình xử lý</h6>
            </div>
            <div class="card-body p-4">
                @if($yeucau->lichSuTrangThais->isEmpty())
                    <div class="text-center text-muted py-2">
                        <span class="badge bg-danger fs-6 rounded-pill px-4 py-2 mb-3">Chờ tiếp nhận</span>
                        <p class="small mb-0">Hồ sơ của bạn đã được gửi và đang chờ phòng ban tiếp nhận.</p>
                    </div>
                @else
                    <div class="position-relative" style="border-left: 2px solid #dee2e6; margin-left: 15px; padding-left: 25px;">
                        @foreach($yeucau->lichSuTrangThais as $ls)
                            <div class="mb-4 position-relative">
                                <div class="position-absolute" style="left: -34px; top: 0;">
                                    @if($loop->first)
                                        <div class="bg-dark rounded-circle border border-2 border-white shadow-sm" style="width: 16px; height: 16px;"></div>
                                    @else
                                        <div class="bg-secondary rounded-circle border border-2 border-white" style="width: 16px; height: 16px;"></div>
                                    @endif
                                </div>
                                <div class="fw-bold {{ $loop->first ? 'text-dark' : 'text-muted' }}">
                                    {{ $ls->TrangThai }}
                                </div>
                                <div class="small text-muted mt-1">
                                    <i class="bi bi-clock me-1"></i> {{ date('d/m/Y H:i', strtotime($ls->NgayCapNhat)) }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    @if(in_array($yeucau->lichSuTrangThais->first()->TrangThai, ['Hoàn thành', 'Từ chối']))
                        <div class="alert alert-success mt-3 mb-0 border-0 bg-success bg-opacity-10 text-success text-center">
                            <i class="bi bi-check-circle-fill me-1"></i> Hồ sơ đã đóng.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
