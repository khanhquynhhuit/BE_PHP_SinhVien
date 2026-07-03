@extends('staff.layouts.main')

@section('title', 'Danh sách Hồ sơ / Yêu cầu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">Hồ sơ & Yêu cầu của Sinh viên</h5>
</div>

<div class="card mb-4 border-0 shadow-sm">
    <div class="card-body px-4 py-3 border-bottom bg-light d-flex justify-content-between align-items-center">
        <form method="GET" action="{{ route('staff.requests.index') }}" class="d-flex align-items-center" style="max-width: 500px; width: 100%;">
            <div class="input-group">
                <input type="text" name="search" class="form-control form-control-sm bg-white" placeholder="Tìm theo Mã YC hoặc MSSV..." value="{{ request('search') }}">
                <select name="status" class="form-select form-select-sm bg-white" style="max-width: 150px;">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ tiếp nhận</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Đã hoàn thành</option>
                </select>
                <button class="btn btn-dark btn-sm px-3" type="submit"><i class="bi bi-search"></i> Tìm</button>
            </div>
            @if(request('search') || request('status'))
                <a href="{{ route('staff.requests.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none ms-2 text-nowrap">Xóa bộ lọc</a>
            @endif
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted" style="font-size: 0.8rem;">
                <tr>
                    <th class="ps-4">Mã YC</th>
                    <th>Ngày nộp</th>
                    <th>Sinh viên (MSSV)</th>
                    <th>Loại yêu cầu</th>
                    <th>Trạng thái</th>
                    <th class="text-end pe-4">Thao tác</th>
                </tr>
            </thead>
            <tbody style="font-size: 0.9rem;">
                @forelse($requests as $yc)
                @php
                    $lastStatus = $yc->lichSuTrangThais->first(); // Đã order by Desc trong controller
                    $statusText = $lastStatus ? $lastStatus->TrangThai : 'Chờ tiếp nhận';

                @endphp
                <tr>
                    <td class="ps-4 fw-medium text-dark">#{{ $yc->MaYeuCau }}</td>
                    <td class="text-muted">{{ $lastStatus ? date('d/m/Y H:i', strtotime($lastStatus->NgayCapNhat)) : 'N/A' }}</td>
                    <td>
                        <div class="fw-medium">{{ $yc->sinhVien->HoTen }}</div>
                        <div class="small text-muted">{{ $yc->MSSV }}</div>
                    </td>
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
                        <a href="{{ route('staff.requests.show', $yc->MaYeuCau) }}" class="btn btn-sm btn-dark rounded-pill px-3">Xử lý</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 d-block mb-2 text-light"></i>
                        Không tìm thấy yêu cầu nào.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card-footer bg-white border-top py-3 px-4">
        {{ $requests->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
