@extends('student.layouts.main')

@section('title', 'Hồ sơ cá nhân')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-person-circle me-2 text-muted"></i>Hồ sơ cá nhân</h5>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <img src="{{ url($student->Avatar ?? 'uploads/requests/0000000000.jpg') }}" alt="Avatar" class="img-thumbnail rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $student->HoTen }}</h5>
                <p class="text-muted small mb-3">{{ $student->MSSV }} &bull; Sinh viên</p>
                
                <hr>
                
                <div class="text-start mt-4">
                    <div class="mb-2"><i class="bi bi-mortarboard me-2 text-muted"></i> <strong>Lớp:</strong> {{ $student->lopHanhChinh->TenLopHC ?? 'Chưa phân lớp' }}</div>
                    <div class="mb-2"><i class="bi bi-book me-2 text-muted"></i> <strong>Ngành:</strong> {{ $student->lopHanhChinh->nganh->TenNganh ?? 'Chưa cập nhật' }}</div>
                    <div class="mb-2"><i class="bi bi-gender-ambiguous me-2 text-muted"></i> <strong>Giới tính:</strong> {{ $student->GioiTinh ?? 'Chưa cập nhật' }}</div>
                    <div class="mb-2"><i class="bi bi-calendar-event me-2 text-muted"></i> <strong>Ngày sinh:</strong> {{ $student->NgaySinh ? date('d/m/Y', strtotime($student->NgaySinh)) : 'Chưa cập nhật' }}</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-4">Cập nhật thông tin</h6>
                
                <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">Email</label>
                            <input type="email" name="Email" class="form-control bg-light" value="{{ old('Email', $student->Email) }}" maxlength="100">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">Số điện thoại</label>
                            <input type="text" name="SDT" class="form-control bg-light" value="{{ old('SDT', $student->SDT) }}" maxlength="20">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium text-dark small">Địa chỉ</label>
                        <input type="text" name="DiaChi" class="form-control bg-light" value="{{ old('DiaChi', $student->DiaChi) }}" maxlength="255">
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-medium text-dark small">Ảnh Đại Diện (Thay đổi)</label>
                        <input type="file" name="Avatar" class="form-control bg-light" accept="image/*">
                        <div class="form-text small text-muted">Hỗ trợ định dạng jpg, png, jpeg, gif (Tối đa 2MB).</div>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold text-dark mb-4">Đổi mật khẩu (Tùy chọn)</h6>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">Mật khẩu mới</label>
                            <input type="password" name="Password" class="form-control bg-light" placeholder="Bỏ trống nếu không đổi">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small">Nhập lại mật khẩu mới</label>
                            <input type="password" name="Password_confirmation" class="form-control bg-light" placeholder="Nhập lại mật khẩu trên">
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
