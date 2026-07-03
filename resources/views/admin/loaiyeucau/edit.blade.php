@extends('admin.layouts.main')

@section('title', 'Sửa Loại Yêu Cầu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-left me-2 text-muted" style="cursor:pointer;" onclick="history.back()"></i>Sửa Loại Yêu Cầu</h5>
</div>

<div class="card mb-4" style="max-width: 600px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.loaiyeucau.update', $loaiYeuCau->MaLoai) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label fw-medium text-dark small">Mã Loại Yêu Cầu</label>
                <input type="text" class="form-control bg-light text-muted" value="{{ $loaiYeuCau->MaLoai }}" readonly disabled>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-medium text-dark small">Tên Loại Yêu Cầu <span class="text-danger">*</span></label>
                <input type="text" name="TenLoai" class="form-control bg-light" required maxlength="100" value="{{ $loaiYeuCau->TenLoai }}">
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Phòng ban tiếp nhận (Xử lý) <span class="text-danger">*</span></label>
                <select name="MaPhong" class="form-select bg-light" required>
                    <option value="">-- Chọn phòng ban --</option>
                    @foreach($phongBans as $pb)
                        <option value="{{ $pb->MaPhong }}" {{ $loaiYeuCau->MaPhong == $pb->MaPhong ? 'selected' : '' }}>
                            {{ $pb->TenPhong }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Biểu mẫu tải về (Tùy chọn)</label>
                @if($loaiYeuCau->BieuMau)
                    <div class="mb-2">
                        <a href="{{ url($loaiYeuCau->BieuMau) }}" target="_blank" class="badge bg-info text-decoration-none">
                            <i class="bi bi-file-earmark-text me-1"></i>Đã có biểu mẫu (Xem)
                        </a>
                    </div>
                @endif
                <input type="file" name="BieuMau" class="form-control bg-light" accept=".pdf,.jpg,.jpeg,.png">
                <div class="form-text mt-1">Tải lên file mới để thay thế file cũ. Hỗ trợ PDF, JPG, PNG (Tối đa 5MB)</div>
            </div>
            
            <hr class="mb-4">
            <div class="text-end">
                <a href="{{ route('admin.loaiyeucau.index') }}" class="btn btn-light border px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endsection
