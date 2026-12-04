@extends('layouts.app')

@section('title', 'Báo Cáo Doanh Thu')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.quanly') }}" class="text-warning mb-2 d-inline-block">
            <i class="fas fa-arrow-left mr-1"></i> Bảng điều khiển Admin
        </a>
        <h1 class="h3 font-weight-bold text-white mb-0">
            <i class="fas fa-chart-line text-warning mr-2"></i> BÁO CÁO THỐNG KÊ DOANH THU CỤM RẠP
        </h1>
    </div>

    <!-- TỔNG QUAN STATS -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="p-3 rounded text-center" style="background:#101438; border: 1px solid #1e2661;">
                <span class="text-muted small text-uppercase font-weight-bold">Tổng Doanh Thu</span>
                <div class="h3 font-weight-bold text-warning my-1">{{ number_format($tongDoanhThu, 0, ',', '.') }} đ</div>
                <small class="text-success"><i class="fas fa-check-circle"></i> Đã thanh toán</small>
            </div>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <div class="p-3 rounded text-center" style="background:#101438; border: 1px solid #1e2661;">
                <span class="text-muted small text-uppercase font-weight-bold">Tổng Vé Đã Bán</span>
                <div class="h3 font-weight-bold text-success my-1">{{ number_format($tongVeDaBan) }}</div>
                <small class="text-muted">Vé xem phim</small>
            </div>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <div class="p-3 rounded text-center" style="background:#101438; border: 1px solid #1e2661;">
                <span class="text-muted small text-uppercase font-weight-bold">Số Cụm Rạp</span>
                <div class="h3 font-weight-bold text-info my-1">{{ number_format($soRap) }}</div>
                <small class="text-muted">Đang hoạt động</small>
            </div>
        </div>

        <div class="col-md-3 col-6 mb-3">
            <div class="p-3 rounded text-center" style="background:#101438; border: 1px solid #1e2661;">
                <span class="text-muted small text-uppercase font-weight-bold">Số Lượng Phim</span>
                <div class="h3 font-weight-bold text-primary my-1">{{ number_format($soPhim) }}</div>
                <small class="text-muted">Trong danh mục</small>
            </div>
        </div>
    </div>

    <!-- TOP 5 PHIM DOANH THU CAO NHẤT -->
    <div class="p-4 rounded mb-4" style="background-color: #101438; border: 1px solid #1a2050;">
        <h4 class="h5 font-weight-bold text-white mb-4">
            <i class="fas fa-trophy text-warning mr-2"></i> TOP 5 PHIM DOANH THU CAO NHẤT
        </h4>

        @forelse($topPhim as $index => $item)
            <div class="mb-3">
                <div class="d-flex justify-content-between font-weight-bold mb-1">
                    <span class="text-white">
                        <strong class="text-warning mr-2">#{{ $index + 1 }}</strong> {{ $item->TenPhim }} ({{ $item->VeBan }} vé)
                    </span>
                    <span class="text-warning">{{ number_format($item->DoanhThu, 0, ',', '.') }} đ ({{ $item->TyLe }}%)</span>
                </div>
                <div class="progress" style="height: 8px; background: rgba(255,255,255,0.06); border-radius: 4px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $item->TyLe }}%;" aria-valuenow="{{ $item->TyLe }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        @empty
            <p class="text-muted">Chưa có dữ liệu thống kê phim.</p>
        @endforelse
    </div>

    <!-- DOANH THU THEO TỪNG CỤM RẠP -->
    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050;">
        <h4 class="h5 font-weight-bold text-white mb-4">
            <i class="fas fa-store-alt text-info mr-2"></i> DOANH THU THEO TỪNG CỤM RẠP
        </h4>

        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0" style="background:transparent;">
                <thead>
                    <tr style="border-bottom: 2px solid #28306e;" class="text-muted small text-uppercase">
                        <th>Tên Rạp Chiếu</th>
                        <th>Khu Vực</th>
                        <th>Địa Chỉ</th>
                        <th>Số Suất Chiếu</th>
                        <th>Vé Đã Bán</th>
                        <th>Doanh Thu</th>
                        <th class="text-center">Chi Tiết</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($theoRap as $rap)
                        <tr>
                            <td class="align-middle font-weight-bold text-white">
                                <i class="fas fa-film mr-2 text-warning"></i> {{ $rap->TenRap }}
                            </td>
                            <td class="align-middle"><span class="badge badge-secondary">{{ $rap->ThanhPho }}</span></td>
                            <td class="align-middle small text-muted">{{ $rap->DiaChi }}</td>
                            <td class="align-middle font-weight-bold">{{ number_format($rap->SuatChieu) }}</td>
                            <td class="align-middle font-weight-bold text-success">{{ number_format($rap->VeBan) }}</td>
                            <td class="align-middle font-weight-bold text-warning">{{ number_format($rap->DoanhThu, 0, ',', '.') }} đ</td>
                            <td class="align-middle text-center">
                                <a href="{{ route('admin.baocao.rap', $rap->RapID) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye mr-1"></i> Xem đơn
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
