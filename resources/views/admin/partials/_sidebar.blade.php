<div class="d-flex align-items-center mb-4 px-2 mt-2">
    <i class="bi bi-shield-check fs-3 text-white me-2"></i>
    <h4 class="mb-0 fw-bold tracking-tight">Admin Panel</h4>
</div>

<hr class="border-secondary opacity-25 mb-4">

<nav class="nav nav-pills flex-column gap-1">
    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-grid me-3 fs-5"></i> Tổng quan
    </a>
    
    <div class="small text-uppercase text-secondary fw-bold mt-4 mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Quản lý tài khoản</div>
    
    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.students.*') ? 'active' : '' }}" href="{{ route('admin.students.index') }}">
        <i class="bi bi-mortarboard me-3 fs-5"></i> Sinh viên
    </a>
    
    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.staffs.*') ? 'active' : '' }}" href="{{ route('admin.staffs.index') }}">
        <i class="bi bi-person-badge me-3 fs-5"></i> Cán bộ & giảng viên
    </a>

    <div class="small text-uppercase text-secondary fw-bold mt-4 mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Quản lý danh mục</div>

    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.khoa.*') ? 'active' : '' }}" href="{{ route('admin.khoa.index') }}">
        <i class="bi bi-building me-3 fs-5"></i> Khoa
    </a>
    
    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.phongban.*') ? 'active' : '' }}" href="{{ route('admin.phongban.index') }}">
        <i class="bi bi-door-open me-3 fs-5"></i> Phòng ban
    </a>
    
    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.nganh.*') ? 'active' : '' }}" href="{{ route('admin.nganh.index') }}">
        <i class="bi bi-diagram-3 me-3 fs-5"></i> Ngành
    </a>
    
    <div class="small text-uppercase text-secondary fw-bold mt-4 mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Quản lý lớp</div>
    
    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.lophc.*') ? 'active' : '' }}" href="{{ route('admin.lophc.index') }}">
        <i class="bi bi-people me-3 fs-5"></i> Lớp hành chính
    </a>
    <div class="small text-uppercase text-secondary fw-bold mt-4 mb-2 px-2" style="font-size: 0.7rem; letter-spacing: 0.5px;">Quản lý quy trình</div>
    
    <a class="nav-link d-flex align-items-center {{ request()->routeIs('admin.loaiyeucau.*') ? 'active' : '' }}" href="{{ route('admin.loaiyeucau.index') }}">
        <i class="bi bi-tags me-3 fs-5"></i> Loại yêu cầu
    </a>
</nav>
