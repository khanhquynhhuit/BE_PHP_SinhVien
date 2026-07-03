@extends('staff.layouts.main')

@section('title', 'Danh sách Sinh viên - ' . $lop->TenLopHC)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">
        <a href="{{ route('staff.classes.index') }}" class="text-muted text-decoration-none me-2"><i class="bi bi-arrow-left"></i></a>
        Lớp Hành chính: {{ $lop->TenLopHC }}
    </h5>
    <span class="badge bg-dark px-3 py-2 fs-6">Sĩ số: {{ $lop->sinhViens->count() }} / {{ $lop->SiSo }}</span>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom py-3">
        <div class="row text-muted small">
            <div class="col-md-4"><strong>Mã lớp:</strong> {{ $lop->MaLopHC }}</div>
            <div class="col-md-4"><strong>Ngành:</strong> {{ $lop->nganh->TenNganh ?? 'N/A' }}</div>
            <div class="col-md-4"><strong>Cố vấn học tập:</strong> Bạn</div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted" style="font-size: 0.85rem;">
                <tr>
                    <th class="ps-4">STT</th>
                    <th>MSSV</th>
                    <th>Họ Tên</th>
                    <th>Ngày Sinh</th>
                    <th>Giới Tính</th>
                    <th>Email</th>
                    <th>SĐT</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lop->sinhViens as $index => $sv)
                <tr>
                    <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                    <td class="fw-medium">{{ $sv->MSSV }}</td>
                    <td>{{ $sv->HoTen }}</td>
                    <td>{{ $sv->NgaySinh ? date('d/m/Y', strtotime($sv->NgaySinh)) : 'N/A' }}</td>
                    <td>{{ $sv->GioiTinh ?? 'N/A' }}</td>
                    <td>{{ $sv->Email ?? 'N/A' }}</td>
                    <td>{{ $sv->SDT ?? 'N/A' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        Chưa có sinh viên nào trong lớp này.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
