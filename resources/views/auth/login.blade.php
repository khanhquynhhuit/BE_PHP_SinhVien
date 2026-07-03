<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập - Hệ Thống Quản Lý</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9f9f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #ffffff;
            border: 1px solid #ebebeb;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
            padding: 40px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-header i {
            font-size: 2.5rem;
            color: #111;
        }

        .form-control {
            border-radius: 8px;
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
            background-color: #fafafa;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #111;
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.05);
        }

        .btn-login {
            border-radius: 8px;
            padding: 12px;
            font-weight: 500;
            background-color: #111;
            color: #fff;
            border: 1px solid #111;
            letter-spacing: 0.3px;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background-color: #222;
            border-color: #222;
            transform: translateY(-1px);
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .input-icon-wrapper .form-control {
            padding-left: 45px;
        }
        
        .form-check-input:checked {
            background-color: #111;
            border-color: #111;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="login-card">
                    <div class="login-header">
                        <!-- <i class="bi bi-shield-check"></i> -->
                        <h4 class="fw-bold mt-3 mb-1 text-dark">Hệ thống quản lý</h4>
                        <p class="text-muted small mb-0">Đăng nhập để tiếp tục</p>
                    </div>
                    
                    @if ($errors->any())
                        <div class="alert alert-dark bg-light border-dark text-dark rounded-3 shadow-sm py-2 px-3 small" role="alert">
                            <i class="bi bi-exclamation-circle me-2"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3 input-icon-wrapper">
                            <i class="bi bi-person"></i>
                            <input type="text" class="form-control" name="username" placeholder="Mã số SV / Mã NV" value="{{ old('username') }}" required autofocus>
                        </div>
                        
                        <div class="mb-4 input-icon-wrapper">
                            <i class="bi bi-key"></i>
                            <input type="password" class="form-control" name="password" placeholder="Mật khẩu" required>
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label text-muted small" for="remember">Ghi nhớ đăng nhập</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-login w-100">
                            ĐĂNG NHẬP
                        </button>
                    </form>
                </div>
                <div class="text-center mt-4 text-muted" style="font-size: 0.8rem;">
                    &copy; {{ date('Y') }} Phát triển bởi Toiiii
                </div>
            </div>
        </div>
    </div>
</body>
</html>
