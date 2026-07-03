@extends('admin.layouts.main')

@section('title', 'Sửa Thông Tin Nhân Sự')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-left me-2 text-muted" style="cursor:pointer;" onclick="history.back()"></i>Sửa Thông Tin Cán Bộ & Giảng Viên</h5>
</div>

<div class="card mb-4" style="max-width: 800px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.staffs.update', $staff->MaNV) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Mã Nhân Viên</label>
                    <input type="text" class="form-control bg-light text-muted" value="{{ $staff->MaNV }}" readonly disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Họ và tên <span class="text-danger">*</span></label>
                    <input type="text" name="HoTen" class="form-control bg-light" required maxlength="100" value="{{ old('HoTen', $staff->HoTen) }}">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Vai trò (Role) <span class="text-danger">*</span></label>
                    <select name="Role" class="form-select bg-light" required>
                        <option value="giangvien" {{ old('Role', $staff->Role) == 'giangvien' ? 'selected' : '' }}>Giảng viên</option>
                        <option value="nhanvien" {{ old('Role', $staff->Role) == 'nhanvien' ? 'selected' : '' }}>Nhân viên</option>
                        <option value="admin" {{ old('Role', $staff->Role) == 'admin' ? 'selected' : '' }}>Admin (Quản trị hệ thống)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Phòng ban</label>
                    <select name="MaPhong" class="form-select bg-light">
                        <option value="">-- Chọn phòng ban --</option>
                        @foreach($phongbans as $pb)
                            <option value="{{ $pb->MaPhong }}" {{ old('MaPhong', $staff->MaPhong) == $pb->MaPhong ? 'selected' : '' }}>{{ $pb->TenPhong }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Giới tính</label>
                    <select name="GioiTinh" class="form-select bg-light">
                        <option value="Nam" {{ old('GioiTinh', $staff->GioiTinh) == 'Nam' ? 'selected' : '' }}>Nam</option>
                        <option value="Nữ" {{ old('GioiTinh', $staff->GioiTinh) == 'Nữ' ? 'selected' : '' }}>Nữ</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Ngày sinh</label>
                    <input type="date" name="NgaySinh" class="form-control bg-light" value="{{ old('NgaySinh', $staff->NgaySinh ? date('Y-m-d', strtotime($staff->NgaySinh)) : '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Số điện thoại</label>
                    <input type="text" name="SDT" class="form-control bg-light" value="{{ old('SDT', $staff->SDT) }}" maxlength="20">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Email</label>
                    <input type="email" name="Email" class="form-control bg-light" value="{{ old('Email', $staff->Email) }}" maxlength="100">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Địa chỉ</label>
                    <input type="text" name="DiaChi" class="form-control bg-light" value="{{ old('DiaChi', $staff->DiaChi) }}" maxlength="255">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Mật khẩu mới (nếu muốn đổi)</label>
                <input type="password" name="Password" class="form-control bg-light" placeholder="Bỏ trống nếu không muốn đổi mật khẩu">
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Ảnh Đại Diện (Avatar)</label>
                <div class="mb-2">
                    <img src="{{ url($staff->Avatar ?? 'uploads/requests/0000000000.jpg') }}" alt="Avatar" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                </div>
                <input type="file" name="Avatar" class="form-control bg-light" accept="image/*">
                <div class="form-text small text-muted">Hỗ trợ định dạng jpg, png, jpeg, gif (Tối đa 2MB). Chọn ảnh mới để thay thế ảnh cũ.</div>
            </div>

            <hr class="mb-4">
            <div class="text-end">
                <a href="{{ route('admin.staffs.index') }}" class="btn btn-light border px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endsection
