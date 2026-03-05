<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Trang chủ') - Rạp Chiếu Phim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background-color: #1e293b !important; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.5); }
        .navbar-brand { font-weight: 800; color: #3b82f6 !important; font-size: 1.5rem; letter-spacing: 1px;}
        .nav-link { color: #cbd5e1 !important; font-weight: 500; margin: 0 10px; transition: color 0.2s; }
        .nav-link:hover { color: #3b82f6 !important; }
        .movie-card { background-color: #1e293b; border: none; border-radius: 12px; overflow: hidden; transition: transform 0.3s; }
        .movie-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.5); }
        .movie-poster { width: 100%; height: 350px; object-fit: cover; }
        footer { background-color: #0b1528; padding: 40px 0; margin-top: 60px; color: #94a3b8; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-camera-reels-fill me-2"></i>CINE TICKET</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Phim Đang Chiếu</a></li>
                    
                    <li class="nav-item"><a class="nav-link" href="{{ route('cinemas.index') }}">Rạp Chiếu</a></li>
                    
                    <li class="nav-item"><a class="nav-link" href="{{ route('promotions') }}">Khuyến Mãi</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Hỗ Trợ</a></li>
                </ul>
                <div class="d-flex align-items-center">
                    <form class="d-flex me-4" action="{{ route('home') }}" method="GET">
                        <input class="form-control bg-dark text-white border-secondary" type="search" name="search" placeholder="Tìm tên phim..." value="{{ request('search') }}" style="border-radius: 20px 0 0 20px;">
                        <button class="btn btn-primary" type="submit" style="border-radius: 0 20px 20px 0;"><i class="bi bi-search"></i></button>
                    </form>
                    
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Đăng Nhập</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Đăng Ký</a>
                    @endguest

                    @auth
                        <div class="dropdown">
                            <button class="btn btn-secondary dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> Chào, {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end mt-2">
                                @if(Auth::user()->role === 'admin')
                                    <li><a class="dropdown-item fw-bold text-primary" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Trang Quản Trị</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif
                                
                                <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="bi bi-person-lines-fill me-2"></i>Tài khoản của tôi</a></li>
                                
                                <li><a class="dropdown-item" href="{{ route('user.tickets') }}"><i class="bi bi-ticket-perforated me-2"></i>Vé của tôi</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth

                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-5 min-vh-100">
        @yield('content')
    </div>

    <footer>
        <div class="container text-center">
            <h4 class="text-white fw-bold mb-3">CINE TICKET</h4>
            <p>Hệ thống đặt vé xem phim trực tuyến hiện đại nhất.</p>
            <div class="mt-3">
                <a href="#" class="text-secondary fs-4 me-3"><i class="bi bi-facebook"></i></a>
                <a href="#" class="text-secondary fs-4 me-3"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-secondary fs-4"><i class="bi bi-youtube"></i></a>
            </div>
            <p class="mt-4 mb-0 small">&copy; 2026 Cine Ticket. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</body>
</html>