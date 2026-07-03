<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');
        
        body { min-height: 100vh; font-family: 'Inter', sans-serif; background-color: #f9f9f9; color: #222; }
        
        /* Sidebar Styling (Dark/Black Theme) */
        .admin-sidebar { 
            width: 260px; min-height: 100vh; 
            background-color: #111 !important; 
            color: #fff;
        }
        .admin-content { width: calc(100% - 260px); }
        
        .nav-pills .nav-link.active, .nav-pills .show>.nav-link { 
            background-color: #fff; 
            color: #111 !important; 
            font-weight: 500;
        }
        .nav-link { color: #a1a1aa; transition: all 0.2s ease; border-radius: 8px; margin-bottom: 4px; padding: 10px 16px; font-size: 0.95rem; }
        .nav-link:hover:not(.active) { color: #fff; background-color: rgba(255,255,255,0.06); }
        
        /* General Cards */
        .card { 
            border: 1px solid #ebebeb; 
            border-radius: 12px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.02); 
            background-color: #fff;
        }
        
        /* Buttons Minimalist */
        .btn-primary { background-color: #111; border-color: #111; color: #fff; }
        .btn-primary:hover { background-color: #222; border-color: #222; }
        .btn-outline-primary { color: #111; border-color: #111; }
        .btn-outline-primary:hover { background-color: #111; color: #fff; }

        @media (max-width: 991.98px) {
            .admin-sidebar { width: 100%; position: static; min-height: auto; }
            .admin-content { width: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-lg-flex min-vh-100">
        <!-- Sidebar -->
        <aside class="admin-sidebar p-3">
            @include('admin.partials._sidebar')
        </aside>
        
        <!-- Main Content -->
        <main class="admin-content flex-grow-1 d-flex flex-column">
            @include('admin.partials._topbar')
            
            <div class="container-fluid py-4 flex-grow-1 px-4">
                @include('admin.partials._flash')
                @yield('content')
            </div>
            
            <!-- Footer -->
            <footer class="bg-white border-top py-3 mt-auto">
                <div class="container-fluid text-center text-muted" style="font-size: 0.8rem;">
                    &copy; {{ date('Y') }} Hệ thống quản lý và xử lý yêu cầu của sinh viên.
                </div>
            </footer>
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
