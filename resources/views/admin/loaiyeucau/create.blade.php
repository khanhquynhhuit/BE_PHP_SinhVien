@extends('admin.layouts.main')

@section('title', 'Thêm Loại Yêu Cầu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-left me-2 text-muted" style="cursor:pointer;" onclick="history.back()"></i>Thêm loại yêu cầu mới</h5>
</div>

<div class="card mb-4" style="max-width: 600px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.loaiyeucau.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium text-dark small">Mã loại yêu cầu <span class="text-danger">*</span></label>
                <input type="text" name="MaLoai" class="form-control bg-light" required maxlength="10" placeholder="VD: YC01">
                @error('MaLoai')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-medium text-dark small">Tên loại yêu cầu <span class="text-danger">*</span></label>
                <input type="text" name="TenLoai" class="form-control bg-light" required maxlength="100" placeholder="VD: Xin bảng điểm">
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Phòng ban tiếp nhận (Xử lý) <span class="text-danger">*</span></label>
                <select name="MaPhong" class="form-select bg-light" required>
                    <option value="">-- Chọn phòng ban --</option>
                    @foreach($phongBans as $pb)
                        <option value="{{ $pb->MaPhong }}">{{ $pb->TenPhong }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Biểu mẫu tải về (Tùy chọn)</label>
                <input type="file" name="BieuMau" class="form-control bg-light" accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text mt-1">Định dạng hỗ trợ: PDF, JPG, PNG (Tối đa 5MB)</div>
            </div>
            
            <hr class="mb-4">
            <div class="text-end">
                <a href="{{ route('admin.loaiyeucau.index') }}" class="btn btn-light border px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4">Lưu</button>
            </div>
        </form>
    </div>
</div>
@endsection
