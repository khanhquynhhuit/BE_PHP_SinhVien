<div class="d-flex flex-column p-3 h-100">
    <a href="{{ route('staff.dashboard') }}" class="d-flex align-items-center mb-4 text-dark text-decoration-none border-bottom pb-3">
        <i class="bi bi-box-seam fs-3 me-2 text-dark"></i>
        <span class="fs-5 fw-bold text-uppercase" style="letter-spacing: 1px;">Nhân Viên</span>
    </a>
    
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('staff.dashboard') }}" class="nav-link {{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid me-2"></i> Bảng điều khiển
            </a>
        </li>
        <li class="nav-item mt-2">
            <a href="{{ route('staff.requests.index') }}" class="nav-link {{ request()->routeIs('staff.requests.*') ? 'active' : '' }}">
                <i class="bi bi-envelope-paper me-2"></i> Hồ sơ / Yêu cầu
                @php
                    $pendingCount = 0;
                    if(auth()->guard('staff')->user()->MaPhong) {
                        $pendingCount = \App\Models\YeuCau::whereHas('loaiYeuCau', function($q) {
                            $q->where('MaPhong', auth()->guard('staff')->user()->MaPhong);
                        })->whereDoesntHave('lichSuTrangThais', function($q) {
                            $q->whereIn('TrangThai', ['Đang xử lý', 'Hoàn thành', 'Từ chối']);
                        })->count();
                    }
                @endphp
                @if($pendingCount > 0)
                    <span class="badge bg-danger ms-2 rounded-pill">{{ $pendingCount }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item mt-2">
            <a href="{{ route('staff.classes.index') }}" class="nav-link {{ request()->routeIs('staff.classes.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Lớp của tôi
            </a>
        </li>
        <li class="nav-item mt-2">
            <a href="{{ route('staff.notifications.index') }}" class="nav-link {{ request()->routeIs('staff.notifications.*') ? 'active' : '' }}">
                <i class="bi bi-bell me-2"></i> Quản lý Thông báo
            </a>
        </li>
    </ul>
    
    <div class="mt-auto border-top pt-3">
        <div class="small text-muted text-center">
            &copy; {{ date('Y') }} QL_SV
        </div>
    </div>
</div>
