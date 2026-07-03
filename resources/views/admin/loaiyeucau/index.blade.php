@extends('admin.layouts.main')

@section('title', 'Quản lý Loại Yêu Cầu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">Danh sách Loại yêu cầu</h5>
    <a href="{{ route('admin.loaiyeucau.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i> Thêm mới
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card mb-4">
    <div class="card-body px-4 py-3 border-bottom">
        <form method="GET" action="{{ route('admin.loaiyeucau.index') }}" class="d-flex align-items-center" style="max-width: 400px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Tìm Mã hoặc Tên..." value="{{ request('search') }}">
                <button class="btn btn-dark btn-sm px-3" type="submit"><i class="bi bi-search"></i></button>
            </div>
            @if(request('search'))
                <a href="{{ route('admin.loaiyeucau.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none ms-2">Xóa</a>
            @endif
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted" style="font-size: 0.8rem;">
                <tr>
                    <th class="ps-4">Mã loại</th>
                    <th>Tên loại yêu cầu</th>
                    <th>Biểu mẫu</th>
                    <th>Phòng ban tiếp nhận</th>
                    <th class="text-end pe-4">Thao tác</th>
                </tr>
            </thead>
            <tbody style="font-size: 0.9rem;">
                @forelse($loaiYeuCaus as $loai)
                <tr>
                    <td class="ps-4 fw-medium">{{$loai->MaLoai}}</td>
                    <td class="fw-bold">{{ $loai->TenLoai }}</td>
                    <td>
                        @if($loai->BieuMau)
                            <a href="{{ url($loai->BieuMau) }}" target="_blank" class="badge bg-info text-decoration-none" title="Xem biểu mẫu">
                                <i class="bi bi-file-earmark-text"></i> Xem
                            </a>
                        @else
                            <span class="text-muted small">Không có</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-dark fw-normal px-2 py-1">{{ $loai->phongBan->TenPhong ?? 'Chưa cấu hình' }}</span>
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.loaiyeucau.edit', $loai->MaLoai) }}" class="btn btn-sm btn-light border text-dark me-1" title="Sửa">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.loaiyeucau.destroy', $loai->MaLoai) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa loại yêu cầu này?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-light border text-danger" title="Xóa">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Không có dữ liệu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card-footer bg-white border-top py-3 px-4">
        {{ $loaiYeuCaus->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
