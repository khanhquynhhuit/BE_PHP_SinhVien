@extends('admin.layouts.main')

@section('title', 'Thêm Cán Bộ/Giảng Viên')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-left me-2 text-muted" style="cursor:pointer;" onclick="history.back()"></i>Thêm Cán Bộ & Giảng Viên Mới</h5>
</div>

<div class="card mb-4" style="max-width: 800px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.staffs.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Mã Nhân Viên <span class="text-danger">*</span></label>
                    <input type="text" name="MaNV" class="form-control bg-light" required maxlength="10" value="{{ old('MaNV') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" name="HoTen" class="form-control bg-light" required maxlength="100" value="{{ old('HoTen') }}">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Vai trò (Role) <span class="text-danger">*</span></label>
                    <select name="Role" class="form-select bg-light" required>
                        <option value="giangvien" {{ old('Role') == 'giangvien' ? 'selected' : '' }}>Giảng viên</option>
                        <option value="nhanvien" {{ old('Role') == 'nhanvien' ? 'selected' : '' }}>Nhân viên</option>
                        <option value="admin" {{ old('Role') == 'admin' ? 'selected' : '' }}>Admin (Quản trị hệ thống)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Phòng ban</label>
                    <select name="MaPhong" class="form-select bg-light">
                        <option value="">-- Chọn phòng ban --</option>
                        @foreach($phongbans as $pb)
                            <option value="{{ $pb->MaPhong }}" {{ old('MaPhong') == $pb->MaPhong ? 'selected' : '' }}>{{ $pb->TenPhong }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Giới tính</label>
                    <select name="GioiTinh" class="form-select bg-light">
                        <option value="Nam" {{ old('GioiTinh') == 'Nam' ? 'selected' : '' }}>Nam</option>
                        <option value="Nữ" {{ old('GioiTinh') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Ngày sinh</label>
                    <input type="date" name="NgaySinh" class="form-control bg-light" value="{{ old('NgaySinh') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Số điện thoại</label>
                    <input type="text" name="SDT" class="form-control bg-light" value="{{ old('SDT') }}" maxlength="20">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Email</label>
                    <input type="email" name="Email" class="form-control bg-light" value="{{ old('Email') }}" maxlength="100">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Địa chỉ</label>
                    <input type="text" name="DiaChi" class="form-control bg-light" value="{{ old('DiaChi') }}" maxlength="255">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Mật khẩu đăng nhập</label>
                <input type="password" name="Password" class="form-control bg-light" placeholder="Bỏ trống sẽ mặc định lấy Mã NV làm mật khẩu">
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Ảnh Đại Diện (Avatar)</label>
                <input type="file" name="Avatar" class="form-control bg-light" accept="image/*">
                <div class="form-text small text-muted">Hỗ trợ định dạng jpg, png, jpeg, gif (Tối đa 2MB).</div>
            </div>

            <hr class="mb-4">
            <div class="text-end">
                <a href="{{ route('admin.staffs.index') }}" class="btn btn-light border px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4">Lưu Nhân Sự</button>
            </div>
        </form>
    </div>
</div>
@endsection
