@extends('admin.layouts.main')

@section('title', 'Sửa Môn Học')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-left me-2 text-muted" style="cursor:pointer;" onclick="history.back()"></i>Sửa thông tin Môn Học</h5>
</div>

<div class="card mb-4" style="max-width: 600px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.monhoc.update', $monhoc->MaMonHoc) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-medium text-dark small">Mã môn học</label>
                <input type="text" class="form-control bg-light text-muted" value="{{ $monhoc->MaMonHoc }}" readonly disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-medium text-dark small">Tên môn học <span class="text-danger">*</span></label>
                <input type="text" name="TenMonHoc" class="form-control bg-light" value="{{ old('TenMonHoc', $monhoc->TenMonHoc) }}" required maxlength="100">
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium text-dark small">Số tín chỉ <span class="text-danger">*</span></label>
                <input type="number" name="SoTinChi" class="form-control bg-light" required min="1" max="15" value="{{ old('SoTinChi', $monhoc->SoTinChi) }}">
            </div>
            <hr class="mb-4">
            <div class="text-end">
                <a href="{{ route('admin.monhoc.index') }}" class="btn btn-light border px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endsection

