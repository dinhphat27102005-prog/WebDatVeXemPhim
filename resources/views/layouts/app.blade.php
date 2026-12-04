<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'MOVANA Cinema') - Đặt Vé Xem Phim Trực Tuyến</title>

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background-color: #060922;
            color: #fff;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.95rem;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .content-wrapper {
            max-width: 1300px;
            margin: 0 auto;
            padding: 0 15px;
            box-sizing: border-box;
            width: 100%;
        }

        /* ================= HEADER ================= */
        .header-container {
            position: fixed;
            top: 0;
            width: 100%;
            background-color: #060922;
            border-bottom: 1px solid #15183c;
            z-index: 9999;
        }

        .navbar-top {
            padding: 0.8rem 0;
            position: relative;
            z-index: 2000;
        }

        .navbar-top .content-wrapper,
        .sub-navbar .content-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand img {
            height: 52px;
            width: auto;
            object-fit: contain;
        }

        .search-box {
            position: relative;
            width: 350px;
        }

        .search-box input {
            width: 100%;
            height: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.05);
            padding-left: 42px;
            padding-right: 15px;
            color: #fff;
            outline: none;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .search-box input:focus {
            background: #fff;
            color: #000;
            border-color: #ffeb00;
        }

        .search-box i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-right .nav-link {
            color: #fff !important;
            font-weight: 600;
            cursor: pointer;
            padding: 0.5rem 0.8rem;
        }

        .nav-right .nav-link:hover {
            color: #f9e000 !important;
        }

        .flag-icon {
            height: 18px;
            margin-right: 5px;
        }

        /* Dropdown Style */
        .dropdown-menu {
            background-color: #12173b;
            border: 1px solid #ffeb00;
            border-radius: 8px;
            margin-top: 8px;
            z-index: 99999 !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8) !important;
        }

        .dropdown-item {
            color: #fff;
            font-weight: 500;
            padding: 10px 20px;
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background-color: #ffeb00;
            color: #000;
            font-weight: 600;
        }

        /* ================= SUB NAV ================= */
        .sub-navbar {
            background-color: #060922;
            border-top: 1px solid #15183c;
            border-bottom: 1px solid #15183c;
            padding: 0.4rem 0;
            position: relative;
            z-index: 1000;
        }

        .sub-nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            gap: 6px;
        }

        .sub-nav-left, .sub-nav-right {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .sub-nav-item a {
            color: #fff !important;
            font-weight: 600;
            padding: 0.45rem 0.65rem;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.8rem;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            border-radius: 4px;
            transition: all 0.2s ease-in-out;
            letter-spacing: 0.2px;
        }

        .sub-nav-item a:hover {
            color: #f9e000 !important;
            background-color: rgba(255, 235, 0, 0.08);
        }

        .sub-nav-item a i {
            margin-right: 5px;
            font-size: 0.85rem;
        }

        /* Mega menu cho Rạp và Thể loại */
        .mega-menu {
            min-width: 600px;
            padding: 15px 20px;
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #121536;
            border: 1px solid #232756;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            z-index: 99999;
        }

        .dropdown:hover .mega-menu,
        .dropdown.show .mega-menu {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .mega-menu a {
            color: #d0d3ff !important;
            text-transform: none;
            font-size: 0.85rem;
            padding: 6px 10px;
            border-radius: 4px;
            transition: 0.2s;
        }

        .mega-menu a:hover {
            color: #ffeb00 !important;
            background: rgba(255, 235, 0, 0.1);
            transform: translateX(4px);
        }

        /* ================= MAIN CONTENT ================= */
        .main-content {
            padding-top: 150px;
            flex: 1;
        }

        /* Alerts */
        .alert-custom {
            border-radius: 8px;
            font-weight: 500;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            margin-bottom: 25px;
        }

        /* Movie Card */
        .movie-card {
            background-color: #101438;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #1a2050;
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .movie-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.6);
            border-color: #ffeb00;
        }

        .movie-poster-wrap {
            position: relative;
            width: 100%;
            padding-top: 145%; /* Aspect ratio ~2:3 */
            overflow: hidden;
            background-color: #0b0e2b;
        }

        .movie-poster-wrap img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .movie-card:hover .movie-poster-wrap img {
            transform: scale(1.05);
        }

        .movie-age-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: #e50914;
            color: #fff;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 4px;
            letter-spacing: 0.5px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.5);
        }

        .movie-body {
            padding: 15px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .movie-title {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 6px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 2.5rem;
        }

        .movie-meta {
            font-size: 0.8rem;
            color: #a0a6d6;
            margin-bottom: 12px;
        }

        .btn-book {
            background-color: #f9e000;
            color: #000;
            font-weight: 700;
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 0.85rem;
            border: none;
            transition: 0.2s;
            text-align: center;
            display: inline-block;
        }

        .btn-book:hover {
            background-color: #ffea2b;
            color: #000;
            transform: scale(1.03);
            text-decoration: none;
        }

        /* ================= FOOTER ================= */
        footer {
            background-color: #060922;
            padding: 40px 0 25px;
            margin-top: 60px;
            border-top: 1px solid #15183c;
        }

        .footer-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .footer-links a {
            color: #d0d3ff;
            margin-left: 20px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .footer-links a:hover {
            color: #f9e000;
        }

        .footer-middle {
            text-align: center;
            font-size: 0.85rem;
            color: #9aa0dc;
            line-height: 1.8;
            border-top: 1px solid rgba(255,255,255,0.06);
            padding-top: 20px;
        }
    </style>
    @yield('styles')
</head>

<body>
    <!-- HEADER -->
    <div class="header-container">
        <div class="navbar-top">
            <div class="content-wrapper">
                <a class="navbar-brand" href="{{ route('home.phimdangchieu') }}">
                    <img src="{{ asset('Images/logomavana.png') }}" alt="MOVANA Cinema" onerror="this.src='{{ asset('Images/logomavana.png') }}'" />
                </a>

                <div class="d-flex align-items-center" style="gap: 20px;">
                    <form method="GET" action="{{ route('home.timkiemphim') }}" class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" name="tenphim" placeholder="Tìm tên phim..." value="{{ request('tenphim') }}" autocomplete="off" />
                    </form>

                    <div class="nav-right">
                        @if(session()->has('USER_SESSION'))
                            @php $sessionUser = session('USER_SESSION'); @endphp
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-user-circle text-warning mr-1"></i> {{ $sessionUser['FullName'] }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                    <div class="dropdown-item text-muted small" style="pointer-events: none;">
                                        Vai trò: <strong class="text-warning">{{ $sessionUser['RoleName'] }}</strong>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    @if($sessionUser['GroupID'] != '1')
                                        <a class="dropdown-item" href="{{ route('thongtincanhan.index') }}">
                                            <i class="fas fa-id-card mr-2"></i> Thông tin cá nhân
                                        </a>
                                        <a class="dropdown-item" href="{{ route('lichsu.datve') }}">
                                            <i class="fas fa-history mr-2"></i> Lịch sử giao dịch
                                        </a>
                                        <div class="dropdown-divider"></div>
                                    @else
                                        <a class="dropdown-item" href="{{ route('admin.quanly') }}">
                                            <i class="fas fa-tachometer-alt mr-2 text-warning"></i> Quản trị hệ thống
                                        </a>
                                        <div class="dropdown-divider"></div>
                                    @endif
                                    <a class="dropdown-item text-danger" href="{{ route('login.signout') }}">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="loginDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-user-circle mr-1"></i> Tài khoản
                                </a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="loginDropdown">
                                    <a class="dropdown-item" href="{{ route('login.index') }}"><i class="fas fa-sign-in-alt mr-2"></i> Đăng nhập</a>
                                    <a class="dropdown-item" href="{{ route('register.index') }}"><i class="fas fa-user-plus mr-2"></i> Đăng ký tài khoản</a>
                                </div>
                            </div>
                        @endif

                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="langDropdown" data-toggle="dropdown">
                                <img src="{{ asset('Images/vietnam_flag.png') }}" class="flag-icon" /> VN
                            </a>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="#"><img src="{{ asset('Images/vietnam_flag.png') }}" class="flag-icon" /> Tiếng Việt</a>
                                <a class="dropdown-item" href="#"><img src="{{ asset('Images/english_flag.png') }}" class="flag-icon" /> English</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @php
            $role = 'Customer';
            if (session()->has('USER_SESSION')) {
                $role = session('USER_SESSION')['RoleName'] ?? 'Customer';
            }
            $allTheLoai = \App\Models\TheLoai::orderBy('TenTheLoai')->get();
            $allRap = \App\Models\RapChieu::orderBy('TenRap')->get();
        @endphp

        <nav class="sub-navbar">
            <div class="content-wrapper">
                <div class="sub-nav-wrapper">
                    <div class="sub-nav-left">
                        <!-- Chọn rạp dropdown -->
                        <div class="sub-nav-item dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-map-marker-alt mr-1 text-warning"></i> Chọn rạp
                            </a>
                            <div class="mega-menu">
                                @foreach($allRap as $rap)
                                    <a href="{{ route('home.phimtheorap', $rap->RapID) }}">
                                        <i class="fas fa-film mr-1 text-warning"></i> <strong>{{ $rap->TenRap }}</strong> ({{ $rap->ThanhPho }})
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Thể loại dropdown -->
                        <div class="sub-nav-item dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fas fa-tags mr-1 text-warning"></i> Thể loại
                            </a>
                            <div class="mega-menu" style="min-width: 450px;">
                                @foreach($allTheLoai as $tl)
                                    <a href="{{ route('home.phimtheotheloai', $tl->MaTheLoai) }}">
                                        <i class="fas fa-chevron-right mr-1 small text-muted"></i> {{ $tl->TenTheLoai }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        @if($role === 'Staff' || (session('USER_SESSION')['GroupID'] ?? '') == '3')
                            <div class="sub-nav-item">
                                <a href="{{ route('hotro.index') }}" style="color:#ffeb00 !important">
                                    <i class="fas fa-headset mr-1"></i> Hỗ Trợ Khách Hàng
                                </a>
                            </div>
                        @endif

                        @if($role === 'Admin' || (session('USER_SESSION')['GroupID'] ?? '') == '1')
                            <div class="sub-nav-item">
                                <a href="{{ route('admin.quanly') }}" style="color:#ffeb00 !important">
                                    <i class="fas fa-user-shield mr-1"></i> Cài Đặt Admin
                                </a>
                            </div>
                        @endif
                    </div>

                    <div class="sub-nav-right">
                        <div class="sub-nav-item">
                            <a href="{{ route('neo4j.index') }}" style="color: #ffeb00 !important; font-weight: 700;">
                                <i class="fas fa-magic mr-1"></i> Gợi Ý Phim
                            </a>
                        </div>

                        <div class="sub-nav-item">
                            <a href="{{ route('promotion.index') }}" style="color: #00e676 !important; font-weight: 700;">
                                <i class="fas fa-gift mr-1"></i> Voucher & Ưu Đãi
                            </a>
                        </div>

                        <div class="sub-nav-item">
                            <a href="{{ route('feedback.index') }}" style="color: #00e676 !important; font-weight: 700;">
                                <i class="fas fa-comments mr-1"></i> Phản Hồi & Khiếu Nại
                            </a>
                        </div>

                        <div class="sub-nav-item">
                            <a href="{{ route('home.chinhsachtichdiem') }}" style="color: #f9e000 !important; font-weight: 700;">
                                <i class="fa fa-star mr-1"></i> Tích Điểm
                            </a>
                        </div>

                        <div class="sub-nav-item">
                            <a href="{{ route('home.gioithieu') }}" style="color: #ffeb00 !important; font-weight: 700;">
                                <i class="fas fa-info-circle mr-1"></i> Giới thiệu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <!-- MAIN BODY -->
    <div class="main-content">
        <div class="content-wrapper">
            <!-- FLASH MESSAGES -->
            @if(session('success'))
                <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle mr-2"></i> {{ session('info') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="content-wrapper">
            <div class="footer-top">
                <div class="footer-copy">© {{ date('Y') }} <strong>MOVANA Cinema</strong>. Hệ thống đặt vé xem phim trực tuyến hiện đại trên Laragon (PHP & MySQL).</div>
                <div class="footer-links">
                    <a href="{{ route('home.gioithieu') }}">Giới thiệu</a>
                    <a href="{{ route('home.chinhsachtichdiem') }}">Chính sách tích điểm</a>
                    <a href="{{ route('home.contact') }}">Liên hệ</a>
                    <a href="{{ route('feedback.index') }}">Hỏi & đáp</a>
                </div>
            </div>
            <div class="footer-middle">
                <strong>CÔNG TY CỔ PHẦN MOVANA ENTERTAINMENT</strong><br />
                Địa chỉ: 135 Hai Bà Trưng, Phường Bến Nghé, Quận 1, TP.HCM | Hotline: 1900 1234 | Email: support@movana.vn<br />
                Nền tảng PHP Laravel 11 / MySQL trên Laragon
            </div>
        </div>
    </footer>

    <!-- SCRIPTS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

    @yield('scripts')
</body>
</html>
