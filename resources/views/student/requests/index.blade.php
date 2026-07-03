@extends('student.layouts.main')

@section('title', 'Lịch sử Yêu cầu')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div>
        <h4 class="fw-bold text-dark mb-1">Lịch sử Yêu cầu</h4>
        <p class="text-muted small mb-0">Theo dõi trạng thái các yêu cầu bạn đã gửi đến nhà trường.</p>
    </div>
    <div class="mt-3 mt-md-0">
        <a href="{{ route('student.requests.create') }}" class="btn btn-dark rounded-pill px-4 shadow-sm">
            <i class="bi bi-plus-lg me-1"></i> Tạo yêu cầu mới
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted" style="font-size: 0.85rem; text-transform: uppercase;">
                    <tr>
                        <th class="ps-4 py-3">Mã Yêu Cầu</th>
                        <th>Loại Yêu Cầu</th>
                        <th>Ngày Gửi</th>
                        <th>Trạng Thái</th>
                        <th class="text-end pe-4">Chi tiết</th>
                    </tr>
                </thead>
                <tbody style="font-size: 0.95rem;">
                    @forelse($requests as $yc)
                    @php
                        $lastStatus = $yc->lichSuTrangThais->first()->TrangThai ?? 'Chờ tiếp nhận';
                    @endphp
                    <tr>
                        <td class="ps-4 py-3 fw-bold text-dark">#{{ $yc->MaYeuCau }}</td>
                        <td>
                            <div class="fw-medium">{{ $yc->loaiYeuCau->TenLoai }}</div>
                            <div class="small text-muted d-flex align-items-center mt-1">
                                @if($yc->file_dinh_kem)
                                    <i class="bi bi-paperclip me-1"></i> Có đính kèm
                                @endif
                            </div>
                        </td>
                        <td class="text-muted">{{ date('d/m/Y H:i', strtotime($yc->lichSuTrangThais->last()->NgayCapNhat ?? $yc->created_at ?? now())) }}</td>
                        <td>
                            @if($lastStatus == 'Chờ tiếp nhận')
                                <span class="badge bg-danger rounded-pill px-3 py-2 fw-normal">Chờ tiếp nhận</span>
                            @elseif($lastStatus == 'Đang xử lý')
                                <span class="badge bg-primary rounded-pill px-3 py-2 fw-normal">Đang xử lý</span>
                            @elseif($lastStatus == 'Hoàn thành')
                                <span class="badge bg-success rounded-pill px-3 py-2 fw-normal">Hoàn thành</span>
                            @elseif($lastStatus == 'Từ chối')
                                <span class="badge bg-secondary rounded-pill px-3 py-2 fw-normal">Từ chối</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('student.requests.show', $yc->MaYeuCau) }}" class="btn btn-sm btn-light border text-dark rounded-circle" style="width: 35px; height: 35px; display:inline-flex; align-items:center; justify-content:center;">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-folder-x fs-1 d-block mb-3 text-light"></i>
                            Bạn chưa có lịch sử yêu cầu nào.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($requests->hasPages())
    <div class="card-footer bg-white border-top py-3 px-4 rounded-bottom-4">
        {{ $requests->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
