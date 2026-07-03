@extends('admin.layouts.main')

@section('title', 'Quản lý sinh viên')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold text-dark mb-0">Danh sách sinh viên</h5>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i> Thêm mới
    </a>
</div>

<div class="card mb-4">
    <div class="card-body px-4 py-3 border-bottom">
        <form id="searchForm" method="GET" action="{{ route('admin.students.index') }}" class="d-flex align-items-center" style="max-width: 400px;">
            <div class="input-group">
                <input type="text" id="searchInput" name="search" class="form-control form-control-sm bg-light" placeholder="Tìm MSSV hoặc Tên..." value="{{ request('search') }}">
                <button class="btn btn-dark btn-sm px-3" type="submit"><i class="bi bi-search"></i></button>
            </div>
            <a href="{{ route('admin.students.index') }}" id="clearSearchBtn" class="btn btn-link btn-sm text-danger text-decoration-none ms-2 {{ request('search') ? '' : 'd-none' }}">Xóa</a>
        </form>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-muted" style="font-size: 0.8rem;">
                <tr>
                    <th class="ps-4">MSSV</th>
                    <th>Họ Tên</th>
                    <th>Giới tính</th>
                    <th>Lớp HC</th>
                    <th>Email</th>
                    <th class="text-end pe-4">Thao tác</th>
                </tr>
            </thead>
            <tbody id="studentTableBody" style="font-size: 0.9rem;">
                @include('admin.students._table_body')
            </tbody>
        </table>
    </div>
    
    <div class="card-footer bg-white border-top py-3 px-4">
        {{ $students->links('pagination::bootstrap-5') }}
    </div>
    
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');
        const clearBtn = document.getElementById('clearSearchBtn');
        const tableBody = document.getElementById('studentTableBody');
        
        // Debounce function to prevent too many requests
        let timeout = null;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value;
            
            // Toggle clear button visibility
            if(query.trim() !== '') {
                clearBtn.classList.remove('d-none');
            } else {
                clearBtn.classList.add('d-none');
            }
            
            // Start AJAX request after 300ms of no typing
            timeout = setTimeout(() => {
                // Change tbody opacity to indicate loading
                tableBody.style.opacity = '0.5';
                
                const url = new URL(searchForm.action);
                url.searchParams.set('search', query);
                
                fetch(url.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest', // Important for Laravel to recognize $request->ajax()
                        'Accept': 'text/html'
                    }
                })
                .then(response => response.text())
                .then(html => {
                    tableBody.innerHTML = html;
                    tableBody.style.opacity = '1';
                    
                    // Update URL browser history (without reloading)
                    window.history.pushState({}, '', url.toString());
                })
                .catch(error => {
                    console.error('Error fetching search results:', error);
                    tableBody.style.opacity = '1';
                });
                
            }, 300);
        });
        
        // Prevent default form submit so we rely completely on AJAX
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
        });
    });
</script>
@endpush

