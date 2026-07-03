<div class="bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <!-- Nút gập sidebar trên mobile -->
        <button class="btn btn-light border d-lg-none me-3" type="button">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h5 class="mb-0 text-dark fw-semibold">@yield('title', 'Dashboard')</h5>
    </div>
    
    <div class="d-flex align-items-center">
        <div class="dropdown">
            <button class="btn btn-light border bg-white dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3 py-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-person-circle fs-5 text-dark"></i>
                <div class="text-start d-none d-md-block ms-1">
                    <div class="fw-semibold text-dark lh-1" style="font-size: 0.9rem;">{{ Auth::guard('staff')->user()->HoTen ?? 'Admin' }}</div>
                </div>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 rounded-3">
                <li><a class="dropdown-item py-2" href="{{ route('admin.profile.index') }}"><i class="bi bi-person me-2 text-muted"></i> Hồ sơ cá nhân</a></li>
                <li><a class="dropdown-item py-2" href="#"><i class="bi bi-gear me-2 text-muted"></i> Cài đặt</a></li>
                <li><hr class="dropdown-divider opacity-10"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger py-2 fw-medium"><i class="bi bi-box-arrow-right me-2"></i> Đăng xuất</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
