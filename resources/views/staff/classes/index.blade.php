@extends('staff.layouts.main')

@section('title', 'Lớp của tôi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">Danh sách Lớp của tôi</h5>
</div>

<ul class="nav nav-tabs mb-4" id="classTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-medium text-dark" id="hanhchinh-tab" data-bs-toggle="tab" data-bs-target="#hanhchinh" type="button" role="tab" aria-controls="hanhchinh" aria-selected="true">
            <i class="bi bi-person-badge me-2"></i>Lớp Cố vấn học tập ({{ $lopHanhChinhs->count() }})
        </button>
    </li>
</ul>

<div class="tab-content" id="classTabsContent">
    <!-- Tab Lớp Hành Chính -->
    <div class="tab-pane fade show active" id="hanhchinh" role="tabpanel" aria-labelledby="hanhchinh-tab">
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-muted" style="font-size: 0.85rem;">
                        <tr>
                            <th class="ps-4">Mã Lớp</th>
                            <th>Tên Lớp</th>
                            <th>Ngành</th>
                            <th>Sĩ số</th>
                            <th class="text-end pe-4">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lopHanhChinhs as $lop)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $lop->MaLopHC }}</td>
                            <td>{{ $lop->TenLopHC }}</td>
                            <td>{{ $lop->nganh->TenNganh ?? 'N/A' }}</td>
                            <td>{{ $lop->SiSo }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('staff.classes.show_hanhchinh', $lop->MaLopHC) }}" class="btn btn-sm btn-dark">
                                    Xem danh sách <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                                Bạn không làm cố vấn học tập cho lớp hành chính nào.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
</div>
@endsection
