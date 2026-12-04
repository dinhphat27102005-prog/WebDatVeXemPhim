@extends('layouts.app')

@section('title', 'Doanh Thu Chi Tiết - ' . $rap->TenRap)

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.baocao') }}" class="text-warning mb-2 d-inline-block">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại báo cáo tổng quan
        </a>
        <h1 class="h3 font-weight-bold text-white mb-1">
            <i class="fas fa-store text-warning mr-2"></i> Báo Cáo Chi Tiết: {{ $rap->TenRap }}
        </h1>
        <p class="text-muted small mb-0">{{ $rap->DiaChi }} | {{ $rap->ThanhPho }} | Hotline: {{ $rap->SoDienThoai ?: '1900 1234' }}</p>
    </div>

    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050;">
        <h5 class="text-white font-weight-bold mb-3">
            <i class="fas fa-receipt text-warning mr-2"></i> Danh Sách Đơn Đặt Vé Tại Rạp ({{ $orders->count() }} đơn)
        </h5>

        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0" style="background:transparent;">
                <thead>
                    <tr style="border-bottom: 2px solid #28306e;" class="text-muted small text-uppercase">
                        <th>Mã Đơn</th>
                        <th>Khách Hàng</th>
                        <th>Phim</th>
                        <th>Số Lượng Vé</th>
                        <th>Vị Trí Ghế</th>
                        <th>Tổng Tiền</th>
                        <th>Thời Gian Đặt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td class="align-middle text-warning font-weight-bold">{{ $order->ma_dat_ve }}</td>
                            <td class="align-middle">{{ $order->khachHang->TenDayDu ?? 'Khách vãng lai' }}</td>
                            <td class="align-middle font-weight-bold">
                                {{ $order->chiTietVes->first()->lichChieu->phim->TenPhim ?? 'Phim' }}
                            </td>
                            <td class="align-middle font-weight-bold text-center">{{ $order->chiTietVes->count() }}</td>
                            <td class="align-middle small">
                                {{ $order->chiTietVes->pluck('gheNgoi.MaGhe')->join(', ') }}
                            </td>
                            <td class="align-middle text-success font-weight-bold">{{ number_format($order->TongTienDonHang, 0, ',', '.') }} đ</td>
                            <td class="align-middle text-muted small">
                                {{ $order->ThoiGianDat ? $order->ThoiGianDat->format('H:i d/m/Y') : '' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Chưa có giao dịch đặt vé nào tại rạp này.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
