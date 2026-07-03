@extends('staff.layouts.main')

@section('title', 'Chi tiết Yêu cầu #' . $yeucau->MaYeuCau)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">
        <a href="{{ route('staff.requests.index') }}" class="text-muted text-decoration-none me-2"><i class="bi bi-arrow-left"></i></a>
        Chi tiết Yêu cầu #{{ $yeucau->MaYeuCau }}
    </h5>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <!-- Thông tin Yêu cầu -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold text-dark">Nội dung yêu cầu</h6>
            </div>
            <div class="card-body p-4">
                <div class="mb-4">
                    <label class="text-muted small fw-medium mb-1">Loại yêu cầu</label>
                    <div class="fs-6 fw-bold">{{ $yeucau->loaiYeuCau->TenLoai }}</div>
                </div>
                
                <div class="mb-4">
                    <label class="text-muted small fw-medium mb-1">Nội dung chi tiết (Sinh viên gửi)</label>
                    <div class="p-3 bg-light rounded border">
                        {!! nl2br(e($yeucau->NoiDung)) !!}
                    </div>
                </div>

                @if($yeucau->file_dinh_kem)
                <div class="mb-0 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="text-muted small fw-medium mb-0">File đính kèm (Live View)</label>
                        <a href="{{ asset($yeucau->file_dinh_kem) }}" target="_blank" class="btn btn-sm btn-outline-secondary py-0" style="font-size: 0.75rem;"><i class="bi bi-box-arrow-up-right me-1"></i>Mở tab mới</a>
                    </div>
                    <div class="border rounded bg-light text-center overflow-hidden">
                        @php
                            $ext = pathinfo($yeucau->file_dinh_kem, PATHINFO_EXTENSION);
                        @endphp
                        @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'gif']))
                            <img src="{{ asset($yeucau->file_dinh_kem) }}" alt="File đính kèm" class="img-fluid" style="max-height: 600px; object-fit: contain;">
                        @elseif(strtolower($ext) === 'pdf')
                            <iframe src="{{ asset($yeucau->file_dinh_kem) }}" width="100%" height="600px" style="border: none; display: block;"></iframe>
                        @else
                            <div class="p-4">
                                <i class="bi bi-file-earmark-arrow-down fs-1 text-secondary mb-2"></i>
                                <p class="mb-2 small">Định dạng file không hỗ trợ xem trước.</p>
                                <a href="{{ asset($yeucau->file_dinh_kem) }}" target="_blank" class="btn btn-sm btn-dark"><i class="bi bi-download me-1"></i> Tải xuống file</a>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Lịch sử trạng thái -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold text-dark">Lịch sử xử lý</h6>
            </div>
            <div class="card-body p-4" id="historyList">
                @if($yeucau->lichSuTrangThais->isEmpty())
                    <p class="text-muted fst-italic mb-0">Chưa có lịch sử xử lý (Chờ tiếp nhận).</p>
                @else
                    <div class="position-relative" style="border-left: 2px solid #e9ecef; margin-left: 10px; padding-left: 20px;">
                        @foreach($yeucau->lichSuTrangThais as $ls)
                            <div class="mb-3 position-relative">
                                <div class="position-absolute" style="left: -27px; top: 0;">
                                    <div class="bg-dark rounded-circle border border-white" style="width: 12px; height: 12px;"></div>
                                </div>
                                <div class="small text-muted mb-1">{{ date('d/m/Y H:i', strtotime($ls->NgayCapNhat)) }}</div>
                                <div class="fw-medium text-dark">
                                    Chuyển trạng thái: 
                                    @if($ls->TrangThai == 'Đang xử lý') <span class="text-primary">{{ $ls->TrangThai }}</span>
                                    @elseif($ls->TrangThai == 'Hoàn thành') <span class="text-success">{{ $ls->TrangThai }}</span>
                                    @elseif($ls->TrangThai == 'Từ chối') <span class="text-secondary">{{ $ls->TrangThai }}</span>
                                    @else <span>{{ $ls->TrangThai }}</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <!-- Action Panel -->
        <div class="card border-dark shadow-sm mb-4">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="mb-0 fw-bold">Cập nhật Trạng thái</h6>
            </div>
            <div class="card-body p-4">
                @php
                    $lastStatus = $yeucau->lichSuTrangThais->first()->TrangThai ?? 'Chờ tiếp nhận';
                @endphp
                
                <div class="mb-4 text-center" id="currentStatusContainer">
                    <span class="d-block text-muted small mb-2">Trạng thái hiện tại</span>
                    @if($lastStatus == 'Chờ tiếp nhận')
                        <span class="badge bg-danger fs-6 px-3 py-2">Chờ tiếp nhận</span>
                    @elseif($lastStatus == 'Đang xử lý')
                        <span class="badge bg-primary fs-6 px-3 py-2">Đang xử lý</span>
                    @elseif($lastStatus == 'Hoàn thành')
                        <span class="badge bg-success fs-6 px-3 py-2">Hoàn thành</span>
                    @elseif($lastStatus == 'Từ chối')
                        <span class="badge bg-secondary fs-6 px-3 py-2">Từ chối</span>
                    @endif
                </div>

                @if(!in_array($lastStatus, ['Hoàn thành', 'Từ chối']))
                <form id="updateStatusForm" action="{{ route('staff.requests.updateStatus', $yeucau->MaYeuCau) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Chuyển sang trạng thái:</label>
                        <select name="TrangThai" class="form-select" required>
                            <option value="">-- Chọn trạng thái --</option>
                            @if($lastStatus == 'Chờ tiếp nhận')
                                <option value="Đang xử lý">Đang xử lý (Tiếp nhận hồ sơ)</option>
                            @endif
                            <option value="Hoàn thành">Hoàn thành (Đã giải quyết xong)</option>
                            <option value="Từ chối">Từ chối (Hồ sơ không hợp lệ)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-medium">Lời nhắn:</label>
                        <textarea name="LoiNhan" class="form-control" rows="3" placeholder="Nhập lời nhắn cho sinh viên..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-medium">Cập nhật</button>
                </form>
                @else
                <div class="alert alert-light border text-center mb-0">
                    <i class="bi bi-info-circle text-muted mb-2 fs-4 d-block"></i>
                    Yêu cầu này đã được đóng và không thể thay đổi trạng thái.
                </div>
                @endif
            </div>
        </div>

        <!-- Thông tin sinh viên -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="mb-0 fw-bold text-dark">Thông tin Sinh viên</h6>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                        <i class="bi bi-person fs-4 text-secondary"></i>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">{{ $yeucau->sinhVien->HoTen }}</div>
                        <div class="text-muted small">MSSV: {{ $yeucau->MSSV }}</div>
                    </div>
                </div>
                <hr>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-muted small">Lớp:</span>
                    <span class="fw-medium small">{{ $yeucau->sinhVien->lopHanhChinh->TenLopHC ?? 'N/A' }}</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-muted small">Ngành:</span>
                    <span class="fw-medium small text-end">{{ $yeucau->sinhVien->lopHanhChinh->nganh->TenNganh ?? 'N/A' }}</span>
                </div>
                <div class="mb-2 d-flex justify-content-between">
                    <span class="text-muted small">Email:</span>
                    <span class="fw-medium small">{{ $yeucau->sinhVien->Email ?? 'N/A' }}</span>
                </div>
                <div class="mb-0 d-flex justify-content-between">
                    <span class="text-muted small">SĐT:</span>
                    <span class="fw-medium small">{{ $yeucau->sinhVien->SDT ?? 'N/A' }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('updateStatusForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const url = form.action;
    const formData = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    
    btn.disabled = true;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Đang xử lý...';
    
    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            // Hiển thị Toast thông báo mượt mà
            const toastEl = document.getElementById('ajaxToast');
            const toastBody = document.getElementById('ajaxToastBody');
            toastEl.classList.remove('bg-danger');
            toastEl.classList.add('bg-success');
            toastBody.textContent = data.message;
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
            
            // Cập nhật Badge trạng thái hiện tại
            const currentStatusContainer = document.getElementById('currentStatusContainer');
            currentStatusContainer.querySelector('.badge').remove();
            let newBadgeHTML = '';
            if (data.newStatus === 'Đang xử lý') newBadgeHTML = '<span class="badge bg-primary fs-6 px-3 py-2">Đang xử lý</span>';
            else if (data.newStatus === 'Hoàn thành') newBadgeHTML = '<span class="badge bg-success fs-6 px-3 py-2">Hoàn thành</span>';
            else if (data.newStatus === 'Từ chối') newBadgeHTML = '<span class="badge bg-secondary fs-6 px-3 py-2">Từ chối</span>';
            
            currentStatusContainer.insertAdjacentHTML('beforeend', newBadgeHTML);
            
            // Cập nhật Lịch sử xử lý bên trái
            const historyList = document.getElementById('historyList');
            let statusColorClass = 'text-dark';
            if (data.newStatus === 'Đang xử lý') statusColorClass = 'text-primary';
            else if (data.newStatus === 'Hoàn thành') statusColorClass = 'text-success';
            else if (data.newStatus === 'Từ chối') statusColorClass = 'text-secondary';
            
            const newHistoryHtml = `
                <div class="mb-3 position-relative">
                    <div class="position-absolute" style="left: -27px; top: 0;">
                        <div class="bg-dark rounded-circle border border-white" style="width: 12px; height: 12px;"></div>
                    </div>
                    <div class="small text-muted mb-1">${data.timestamp}</div>
                    <div class="fw-medium text-dark">
                        Chuyển trạng thái: <span class="${statusColorClass}">${data.newStatus}</span>
                    </div>
                </div>
            `;
            
            if (historyList.querySelector('p.fst-italic')) {
                historyList.innerHTML = `<div class="position-relative" style="border-left: 2px solid #e9ecef; margin-left: 10px; padding-left: 20px;">${newHistoryHtml}</div>`;
            } else {
                const innerList = historyList.querySelector('.position-relative');
                innerList.insertAdjacentHTML('afterbegin', newHistoryHtml); // add to top, no wait, the loop was appending? Actually it's ordered by desc, so top is newest.
            }
            
            // Trả lại trạng thái nút
            btn.innerHTML = originalText;
            btn.disabled = false;
            
            // Nếu trạng thái đã đóng (Hoàn thành / Từ chối), ẩn form đi
            if(data.isClosed) {
                form.style.display = 'none';
                form.insertAdjacentHTML('afterend', `
                    <div class="alert alert-light border text-center mb-0 mt-3">
                        <i class="bi bi-info-circle text-muted mb-2 fs-4 d-block"></i>
                        Yêu cầu này đã được đóng và không thể thay đổi trạng thái.
                    </div>
                `);
            } else {
                // Xóa option "Đang xử lý" ra khỏi dropdown nếu đã chuyển sang đang xử lý
                if (data.newStatus === 'Đang xử lý') {
                    const processingOption = form.querySelector('option[value="Đang xử lý"]');
                    if (processingOption) processingOption.remove();
                    form.querySelector('select').value = "";
                }
            }
        }
    })
    .catch(err => {
        btn.innerHTML = originalText;
        btn.disabled = false;
        alert('Có lỗi xảy ra trong quá trình AJAX, vui lòng thử lại.');
    });
});
</script>
@endpush
