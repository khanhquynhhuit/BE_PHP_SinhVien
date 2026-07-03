@extends('staff.layouts.main')

@section('title', 'Quản lý Thông báo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">Quản lý Thông báo Sinh viên</h5>
    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addNotificationModal">
        <i class="bi bi-plus-lg me-1"></i> Đăng thông báo
    </button>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted" style="font-size: 0.85rem;">
                <tr>
                    <th class="ps-4">Mã TB</th>
                    <th>Tiêu đề</th>
                    <th>Loại</th>
                    <th>Ngày đăng</th>
                    <th>Người đăng</th>
                    <th class="text-end pe-4">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $tb)
                <tr>
                    <td class="ps-4 fw-medium">{{ $tb->MaTB }}</td>
                    <td>{{ $tb->TieuDe }}</td>
                    <td><span class="badge bg-secondary">{{ $tb->LoaiTB }}</span></td>
                    <td>{{ date('d/m/Y H:i', strtotime($tb->NgayDang)) }}</td>
                    <td>{{ $tb->nhanVien->HoTen ?? 'Hệ thống' }}</td>
                    <td class="text-end pe-4">
                        <form action="{{ route('staff.notifications.destroy', $tb->MaTB) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa thông báo này?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i> Xóa
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        Chưa có thông báo nào được đăng tải.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Đăng Thông Báo -->
<div class="modal fade" id="addNotificationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('staff.notifications.store') }}" method="POST">
                @csrf
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold">Đăng Thông báo mới</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-medium">Tiêu đề</label>
                        <input type="text" name="TieuDe" class="form-control" required placeholder="Nhập tiêu đề thông báo...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Phân loại</label>
                        <select name="LoaiTB" class="form-select" required>
                            <option value="Thông báo chung">Thông báo chung</option>
                            <option value="Học vụ">Học vụ</option>
                            <option value="Sự kiện">Sự kiện</option>
                            <option value="Cảnh báo">Cảnh báo</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-medium">Nội dung</label>
                        <textarea name="NoiDung" class="form-control" rows="5" required placeholder="Nhập nội dung chi tiết..."></textarea>
                        <div class="form-text">Bạn có thể sử dụng nội dung đơn giản. (Sau này có thể tích hợp CKEditor)</div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-dark">Đăng tải</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
