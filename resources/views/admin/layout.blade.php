<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Movie Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', sans-serif; margin: 0; overflow-x: hidden; }
        
        /* --- SIDEBAR --- */
        .sidebar { width: 260px; background-color: #0b1528; height: 100vh; position: fixed; top: 0; left: 0; overflow-y: auto; z-index: 1000; }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }
        .sidebar .brand { background-color: #3b82f6; color: white; padding: 18px; text-align: center; font-weight: 700; font-size: 1.2rem; letter-spacing: 1px; }

        .sidebar .nav-link { color: #94a3b8; padding: 12px 20px; margin: 4px 15px; border-radius: 6px; font-size: 0.9rem; display: flex; align-items: center; justify-content: space-between; transition: all 0.2s; text-decoration: none; }
        .sidebar .nav-link:hover { color: #ffffff; background-color: rgba(255,255,255,0.05); }
        .sidebar .nav-link i.main-icon { width: 25px; font-size: 1.1rem; margin-right: 8px; }

        /* --- SUBMENU --- */
        .sidebar .submenu .nav-link { padding: 10px 20px 10px 45px; font-size: 0.85rem; margin: 4px 15px; background-color: transparent; }
        
        /* --- TRẠNG THÁI ACTIVE: CHỈ CHỮ TRẮNG + VẠCH XANH, KHÔNG BÔI NỀN --- */
        .sidebar .nav-link.active-sub {
            color: #ffffff !important;
            background-color: transparent !important; /* Tuyệt đối không bôi xanh nền */
            font-weight: 600;
            box-shadow: none !important;
            border-left: 4px solid #3b82f6; /* Vạch xanh nhỏ bên trái cho tinh tế */
            border-radius: 0;
        }

        .main-wrapper { margin-left: 260px; min-height: 100vh; display: flex; flex-direction: column; }
        .topbar { background-color: #ffffff; padding: 12px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 999; }
        .avatar { width: 35px; height: 35px; background-color: #3b82f6; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; }
        .content-area { padding: 30px; flex-grow: 1; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">ADMIN</div>
        <ul class="nav flex-column mt-3 mb-5 pb-5">
            
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuDashboard">
                    <div><i class="bi bi-speedometer2 main-icon"></i> Dashboard</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin') ? 'show' : '' }} submenu" id="menuDashboard">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin') ? 'active-sub' : '' }}" href="{{ route('admin.dashboard') }}">Tổng quan</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Doanh thu theo phim</a></li>
                        <li class="nav-item"><a class="nav-link" href="#">Doanh thu theo rạp</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuCinema">
                    <div><i class="bi bi-shop main-icon"></i> Quản lý rạp phim</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin/cinemas*') ? 'show' : '' }} submenu" id="menuCinema">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/cinemas') ? 'active-sub' : '' }}" href="{{ route('admin.cinemas.index') }}">Danh sách rạp phim</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/cinemas/create') ? 'active-sub' : '' }}" href="{{ route('admin.cinemas.create') }}">Tạo rạp phim</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuMovie">
                    <div><i class="bi bi-film main-icon"></i> Quản lý phim</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin/movies*') ? 'show' : '' }} submenu" id="menuMovie">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/movies') ? 'active-sub' : '' }}" href="{{ route('admin.movies.index') }}">Danh sách phim</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/movies/create') ? 'active-sub' : '' }}" href="{{ route('admin.movies.create') }}">Tạo phim</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuShowtime">
                    <div><i class="bi bi-calendar-check main-icon"></i> Quản lý lịch chiếu</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin/showtimes*') ? 'show' : '' }} submenu" id="menuShowtime">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/showtimes') ? 'active-sub' : '' }}" href="{{ route('admin.showtimes.index') }}">Danh sách lịch chiếu</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/showtimes/create') ? 'active-sub' : '' }}" href="{{ route('admin.showtimes.create') }}">Thêm lịch chiếu</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item"><a class="nav-link" href="#"><div><i class="bi bi-clock main-icon"></i> Quản lý suất chiếu</div></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->is('admin/bookings*') ? 'active-sub' : '' }}" href="{{ route('admin.bookings.index') }}"><div><i class="bi bi-receipt main-icon"></i> Quản lý đơn hàng</div></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><div><i class="bi bi-tags main-icon"></i> Quản lý giá vé</div></a></li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuPromotion">
                    <div><i class="bi bi-gift main-icon"></i> Quản lý khuyến mại</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin/promotions*') ? 'show' : '' }} submenu" id="menuPromotion">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/promotions') ? 'active-sub' : '' }}" href="{{ route('admin.promotions.index') }}">Danh sách khuyến mại</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/promotions/create') ? 'active-sub' : '' }}" href="{{ route('admin.promotions.create') }}">Thêm mới</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item"><a class="nav-link" href="#"><div><i class="bi bi-file-earmark-text main-icon"></i> Quản lý bài viết</div></a></li>
            <li class="nav-item"><a class="nav-link {{ request()->is('admin/users*') ? 'active-sub' : '' }}" href="{{ route('admin.users.index') }}"><div><i class="bi bi-person main-icon"></i> Quản lý user</div></a></li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuGenre">
                    <div><i class="bi bi-collection main-icon"></i> Quản lý thể loại</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin/genres*') ? 'show' : '' }} submenu" id="menuGenre">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/genres') ? 'active-sub' : '' }}" href="{{ route('admin.genres.index') }}">Danh sách thể loại</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/genres/create') ? 'active-sub' : '' }}" href="{{ route('admin.genres.create') }}">Thêm thể loại</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuCountry">
                    <div><i class="bi bi-globe main-icon"></i> Quản lý quốc gia</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin/countries*') ? 'show' : '' }} submenu" id="menuCountry">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/countries') ? 'active-sub' : '' }}" href="{{ route('admin.countries.index') }}">Danh sách quốc gia</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/countries/create') ? 'active-sub' : '' }}" href="{{ route('admin.countries.create') }}">Thêm quốc gia</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#menuCombo">
                    <div><i class="bi bi-cup-straw main-icon"></i> Quản lý combo-nước</div>
                    <i class="bi bi-chevron-down small toggle-icon"></i>
                </a>
                <div class="collapse {{ request()->is('admin/combos*') ? 'show' : '' }} submenu" id="menuCombo">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/combos') ? 'active-sub' : '' }}" href="{{ route('admin.combos.index') }}">Danh sách Combo</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/combos/create') ? 'active-sub' : '' }}" href="{{ route('admin.combos.create') }}">Thêm Combo</a></li>
                    </ul>
                </div>
            </li>

            <li class="nav-item"><a class="nav-link" href="#"><div><i class="bi bi-person-video main-icon"></i> Quản lý đạo diễn</div></a></li>
            <li class="nav-item"><a class="nav-link" href="#"><div><i class="bi bi-people main-icon"></i> Quản lý diễn viên</div></a></li>
        </ul>
    </div>

    <div class="main-wrapper">
        <div class="topbar">
            <div class="breadcrumb-area">
                <i class="bi bi-house me-1"></i> Admin / <span class="fw-bold text-dark">@yield('title')</span>
            </div>
            
            <div class="dropdown">
                <div class="d-flex align-items-center" role="button" data-bs-toggle="dropdown">
                    <div class="me-3 text-end d-none d-md-block">
                        <div class="fw-bold text-dark" style="font-size: 0.9rem;">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="text-muted" style="font-size: 0.8rem;">{{ Auth::user()->email ?? '' }}</div>
                    </div>
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li><a class="dropdown-item py-2" href="{{ route('user.profile') }}"><i class="bi bi-person-circle me-2"></i> Hồ sơ</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger py-2"><i class="bi bi-box-arrow-right me-2"></i> Đăng xuất</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <div class="content-area">
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Tự động đổi icon mũi tên khi đóng mở menu
        document.querySelectorAll('.nav-link[data-bs-toggle="collapse"]').forEach(function(el) {
            el.addEventListener('click', function() {
                let icon = this.querySelector('.toggle-icon');
                if(icon) {
                    setTimeout(() => {
                        if(this.getAttribute('aria-expanded') === 'true') {
                            icon.classList.replace('bi-chevron-down', 'bi-chevron-up');
                        } else {
                            icon.classList.replace('bi-chevron-up', 'bi-chevron-down');
                        }
                    }, 50);
                }
            });
        });
    </script>
</body>
</html>