@extends('layouts.app')

@section('title', 'Quản Trị Hệ Thống')

@section('styles')
<style>
    .stat-card {
        background-color: #101438;
        border-radius: 12px;
        padding: 25px;
        border: 1px solid #1c235a;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        transition: transform 0.2s;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        border-color: #ffeb00;
    }
    .stat-icon {
        font-size: 2.2rem;
        opacity: 0.85;
    }
    .admin-nav-card {
        background: #141944;
        border: 1px solid #232c70;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        text-decoration: none !important;
        display: block;
        transition: all 0.25s;
    }
    .admin-nav-card:hover {
        background: #ffeb00;
        color: #000 !important;
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(255, 235, 0, 0.3);
    }
    .admin-nav-card:hover i, .admin-nav-card:hover h5, .admin-nav-card:hover p {
        color: #000 !important;
    }
</style>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 font-weight-bold text-white mb-1">
                <i class="fas fa-shield-alt text-warning mr-2"></i> BẢNG ĐIỀU KHIỂN QUẢN TRỊ VIÊN
            </h1>
            <p class="text-muted small mb-0">Hệ thống quản lý cụm rạp MOVANA Cinema - Cơ sở dữ liệu MySQL trên Laragon</p>
        </div>
        <span class="badge badge-warning px-3 py-2 font-weight-bold">Vai trò: Administrator</span>
    </div>

    <!-- STATS ROW -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase font-weight-bold">Tổng Doanh Thu</div>
                    <div class="h4 font-weight-bold text-warning mb-0">{{ number_format($tongDoanhThu, 0, ',', '.') }} đ</div>
                </div>
                <i class="fas fa-money-bill-wave text-warning stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase font-weight-bold">Đơn Đặt Vé</div>
                    <div class="h4 font-weight-bold text-success mb-0">{{ number_format($tongDonHang) }}</div>
                </div>
                <i class="fas fa-shopping-cart text-success stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase font-weight-bold">Tổng Số Phim</div>
                    <div class="h4 font-weight-bold text-info mb-0">{{ number_format($tongPhim) }}</div>
                </div>
                <i class="fas fa-film text-info stat-icon"></i>
            </div>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <div class="stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase font-weight-bold">Người Dùng</div>
                    <div class="h4 font-weight-bold text-primary mb-0">{{ number_format($tongNguoiDung) }}</div>
                </div>
                <i class="fas fa-users text-primary stat-icon"></i>
            </div>
        </div>
    </div>

    <!-- QUICK ADMIN NAVIGATION TILES -->
    <h5 class="text-white font-weight-bold text-uppercase mb-3">
        <i class="fas fa-th-large text-warning mr-2"></i> Chức Năng Quản Lý
    </h5>

    <div class="row mb-5">
        <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('admin.danhsachphim') }}" class="admin-nav-card">
                <i class="fas fa-film fa-2x text-warning mb-2"></i>
                <h5 class="font-weight-bold text-white mb-1">Quản Lý Phim</h5>
                <p class="text-muted small mb-0">Thêm, sửa, dừng chiếu phim</p>
            </a>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('admin.themlichchieu') }}" class="admin-nav-card">
                <i class="fas fa-calendar-plus fa-2x text-info mb-2"></i>
                <h5 class="font-weight-bold text-white mb-1">Thêm Lịch Chiếu</h5>
                <p class="text-muted small mb-0">Xếp lịch chiếu cho các rạp</p>
            </a>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('admin.nguoidung') }}" class="admin-nav-card">
                <i class="fas fa-users-cog fa-2x text-success mb-2"></i>
                <h5 class="font-weight-bold text-white mb-1">Người Dùng & Quyền</h5>
                <p class="text-muted small mb-0">Phân quyền Staff / Customer</p>
            </a>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <a href="{{ route('admin.baocao') }}" class="admin-nav-card">
                <i class="fas fa-chart-line fa-2x text-danger mb-2"></i>
                <h5 class="font-weight-bold text-white mb-1">Báo Cáo Doanh Thu</h5>
                <p class="text-muted small mb-0">Thống kê doanh số theo rạp & phim</p>
            </a>
        </div>
    </div>

    <!-- TABLES ROW: RECENT ORDERS & RECENT LOGS -->
    <div class="row">
        <!-- ĐƠN HÀNG GẦN ĐÂY -->
        <div class="col-lg-6 mb-4">
            <div class="p-4 rounded h-100" style="background:#101438; border: 1px solid #1a2050;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-weight-bold text-white mb-0">
                        <i class="fas fa-receipt text-warning mr-2"></i> Đơn Đặt Vé Mới Nhất
                    </h5>
                    <a href="{{ route('admin.baocao') }}" class="text-warning small">Xem tất cả</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-dark table-sm table-hover mb-0" style="background:transparent;">
                        <thead>
                            <tr class="text-muted small">
                                <th>Mã Đơn</th>
                                <th>Khách Hàng</th>
                                <th>Tổng Tiền</th>
                                <th>Thời Gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr>
                                    <td class="text-warning font-weight-bold">{{ $order->ma_dat_ve }}</td>
                                    <td>{{ $order->khachHang->TenDayDu ?? 'Khách vãng lai' }}</td>
                                    <td class="text-success font-weight-bold">{{ number_format($order->TongTienDonHang, 0, ',', '.') }} đ</td>
                                    <td class="text-muted small">{{ $order->ThoiGianDat ? $order->ThoiGianDat->format('H:i d/m') : '' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Chưa có giao dịch nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- NHẬT KÝ HOẠT ĐỘNG GẦN ĐÂY -->
        <div class="col-lg-6 mb-4">
            <div class="p-4 rounded h-100" style="background:#101438; border: 1px solid #1a2050;">
                <h5 class="font-weight-bold text-white mb-3">
                    <i class="fas fa-history text-info mr-2"></i> Nhật Ký Hoạt Động (Audit Log)
                </h5>

                <div class="table-responsive">
                    <table class="table table-dark table-sm table-hover mb-0" style="background:transparent;">
                        <thead>
                            <tr class="text-muted small">
                                <th>Thời Gian</th>
                                <th>Tài Khoản</th>
                                <th>Hành Động</th>
                                <th>Kết Quả</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs as $log)
                                <tr>
                                    <td class="text-muted small">{{ $log->ThoiGian ? \Carbon\Carbon::parse($log->ThoiGian)->format('H:i:s d/m') : '' }}</td>
                                    <td class="font-weight-bold">{{ $log->Username ?: 'Khách' }}</td>
                                    <td class="small">{{ $log->HanhDong }}</td>
                                    <td>
                                        @if($log->KetQua === 'SUCCESS')
                                            <span class="badge badge-success">Thành công</span>
                                        @else
                                            <span class="badge badge-danger">Thất bại</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Chưa có nhật ký ghi nhận.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
