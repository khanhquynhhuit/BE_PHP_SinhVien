@extends('admin.layouts.main')

@section('title', 'Sửa Lớp Hành Chính')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-arrow-left me-2 text-muted" style="cursor:pointer;" onclick="history.back()"></i>Sửa thông tin Lớp Hành Chính</h5>
</div>

<div class="card mb-4" style="max-width: 800px;">
    <div class="card-body p-4">
        <form action="{{ route('admin.lophc.update', $lophc->MaLopHC) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Mã lớp HC</label>
                    <input type="text" class="form-control bg-light text-muted" value="{{ $lophc->MaLopHC }}" readonly disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium text-dark small">Tên lớp HC <span class="text-danger">*</span></label>
                    <input type="text" name="TenLopHC" class="form-control bg-light" value="{{ old('TenLopHC', $lophc->TenLopHC) }}" required maxlength="100">
                </div>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Sĩ số <span class="text-danger">*</span></label>
                    <input type="number" name="SiSo" class="form-control bg-light" required min="0" value="{{ old('SiSo', $lophc->SiSo) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Ngành <span class="text-danger">*</span></label>
                    <select name="MaNganh" class="form-select bg-light" required>
                        <option value="">-- Chọn Ngành --</option>
                        @foreach($nganhs as $nganh)
                            <option value="{{ $nganh->MaNganh }}" {{ old('MaNganh', $lophc->MaNganh) == $nganh->MaNganh ? 'selected' : '' }}>{{ $nganh->TenNganh }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium text-dark small">Cố vấn học tập</label>
                    <select name="MaCoVan" class="form-select bg-light">
                        <option value="">-- Chưa phân công --</option>
                        @foreach($covans as $cv)
                            <option value="{{ $cv->MaNV }}" {{ old('MaCoVan', $lophc->MaCoVan) == $cv->MaNV ? 'selected' : '' }}>{{ $cv->HoTen }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <hr class="mb-4">
            <div class="text-end">
                <a href="{{ route('admin.lophc.index') }}" class="btn btn-light border px-4 me-2">Hủy bỏ</a>
                <button type="submit" class="btn btn-primary px-4">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>
@endsection

