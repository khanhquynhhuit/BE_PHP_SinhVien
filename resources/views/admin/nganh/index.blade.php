@extends('admin.layouts.main')

@section('title', 'Quản lý ngành')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">Danh sách Ngành</h5>
    <a href="{{ route('admin.nganh.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i> Thêm mới
    </a>
</div>

<div class="card mb-4">
    <div class="card-body px-4 py-3 border-bottom">
        <form method="GET" action="{{ route('admin.nganh.index') }}" class="d-flex align-items-center" style="max-width: 400px;">
            <div class="input-group">
                <input type="text" name="search" class="form-control form-control-sm bg-light" placeholder="Tìm Mã ngành hoặc Tên..." value="{{ request('search') }}">
                <button class="btn btn-dark btn-sm px-3" type="submit"><i class="bi bi-search"></i></button>
            </div>
            @if(request('search'))
                <a href="{{ route('admin.nganh.index') }}" class="btn btn-link btn-sm text-danger text-decoration-none ms-2">Xóa</a>
            @endif
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted" style="font-size: 0.8rem;">
                <tr>
                    <th class="ps-4">Mã ngành</th>
                    <th>Tên ngành</th>
                    <th>Thuộc khoa</th>
                    <th class="text-end pe-4">Thao tác</th>
                </tr>
            </thead>
            <tbody style="font-size: 0.9rem;">
                @forelse($nganhs as $nganh)
                <tr>
                    <td class="ps-4 fw-medium">{{ $nganh->MaNganh }}</td>
                    <td>{{ $nganh->TenNganh }}</td>
                    <td>{{ $nganh->khoa->TenKhoa ?? '' }}</td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.nganh.edit', $nganh->MaNganh) }}" class="btn btn-sm btn-light border text-dark me-1" title="Sửa">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.nganh.destroy', $nganh->MaNganh) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa Ngành này?');">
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
                    <td colspan="4" class="text-center py-4 text-muted">Không có dữ liệu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="card-footer bg-white border-top py-3 px-4">
        {{ $nganhs->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection

