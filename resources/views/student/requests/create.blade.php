@extends('student.layouts.main')

@section('title', 'Tạo Yêu Cầu Mới')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('student.requests.index') }}" class="btn btn-light border text-dark me-3 rounded-circle" style="width: 40px; height: 40px; display:flex; align-items:center; justify-content:center;">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h4 class="fw-bold text-dark mb-0">Tạo Yêu Cầu Mới</h4>
                <p class="text-muted small mb-0">Điền thông tin và gửi yêu cầu đến các phòng ban chức năng.</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-5">
                <form action="{{ route('student.requests.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Loại yêu cầu <span class="text-danger">*</span></label>
                        <select name="MaLoai" class="form-select bg-light @error('MaLoai') is-invalid @enderror" required>
                            <option value="">-- Chọn loại yêu cầu --</option>
                            @foreach($loaiYeuCaus as $loai)
                                <option value="{{ $loai->MaLoai }}" data-template="{{ $loai->BieuMau ? url($loai->BieuMau) : '' }}" {{ old('MaLoai') == $loai->MaLoai ? 'selected' : '' }}>
                                    {{ $loai->TenLoai }} (Xử lý bởi: {{ $loai->phongBan->TenPhong ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                        @error('MaLoai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="template-container" class="mb-4 d-none">
                        <div class="alert alert-info py-2 mb-0 d-flex align-items-center">
                            <i class="bi bi-file-earmark-text fs-4 me-3"></i>
                            <div>
                                <strong>Biểu mẫu đính kèm:</strong> Vui lòng tải xuống, điền thông tin và đính kèm lại bên dưới.
                                <br>
                                <a href="#" id="template-link" target="_blank" class="text-decoration-none fw-bold">Tải xuống biểu mẫu <i class="bi bi-download ms-1"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea name="NoiDung" rows="5" class="form-control bg-light @error('NoiDung') is-invalid @enderror" placeholder="Mô tả rõ yêu cầu của bạn (VD: Lý do xin bảng điểm, môn học cần hủy...)" required>{{ old('NoiDung') }}</textarea>
                        @error('NoiDung')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold text-dark">File đính kèm (Tùy chọn)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-paperclip"></i></span>
                            <input type="file" name="file_dinh_kem" class="form-control bg-light @error('file_dinh_kem') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i>Hỗ trợ định dạng: JPG, PNG, PDF. Kích thước tối đa: 2MB.</div>
                        @error('file_dinh_kem')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="mb-4">
                    <div class="text-end">
                        <a href="{{ route('student.dashboard') }}" class="btn btn-link text-muted text-decoration-none me-3">Hủy bỏ</a>
                        <button type="submit" class="btn btn-dark px-5 py-2 fw-medium rounded-pill shadow-sm">Gửi Yêu Cầu <i class="bi bi-send ms-2"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.querySelector('select[name="MaLoai"]');
        const templateContainer = document.getElementById('template-container');
        const templateLink = document.getElementById('template-link');

        function checkTemplate() {
            const selectedOption = select.options[select.selectedIndex];
            const templateUrl = selectedOption.getAttribute('data-template');
            
            if (templateUrl) {
                templateLink.href = templateUrl;
                templateContainer.classList.remove('d-none');
            } else {
                templateContainer.classList.add('d-none');
            }
        }

        select.addEventListener('change', checkTemplate);
        
        // Initial check in case of validation error reload
        if (select.value) {
            checkTemplate();
        }
    });
</script>
@endsection
