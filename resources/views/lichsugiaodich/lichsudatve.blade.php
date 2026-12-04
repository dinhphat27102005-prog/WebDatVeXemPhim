@extends('layouts.app')

@section('title', 'Lịch Sử Giao Dịch Đặt Vé')

@section('content')
    <div class="mb-4">
        <a href="{{ route('home.phimdangchieu') }}" class="text-warning mb-2 d-inline-block">
            <i class="fas fa-arrow-left mr-1"></i> Trang chủ
        </a>
        <h1 class="h3 font-weight-bold text-white mb-1">
            <i class="fas fa-history text-warning mr-2"></i> LỊCH SỬ GIAO DỊCH ĐẶT VÉ
        </h1>
        <p class="text-muted small mb-0">Quản lý các đơn đặt vé và vé điện tử của bạn</p>
    </div>

    @forelse($history as $order)
        <div class="p-4 rounded mb-4" style="background-color: #101438; border: 1px solid #1a2050;">
            <div class="d-flex justify-content-between align-items-center flex-wrap pb-3 mb-3 border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
                <div>
                    <span class="text-muted small">MÃ ĐƠN HÀNG:</span>
                    <strong class="text-warning h5 font-weight-bold ml-1 mb-0">{{ $order->ma_dat_ve }}</strong>
                    <span class="badge badge-success ml-2 px-2 py-1">{{ $order->TrangThaiDonHang }}</span>
                </div>
                <div class="text-muted small mt-2 mt-md-0">
                    <i class="far fa-clock mr-1"></i> Ngày đặt: {{ $order->ThoiGianDat ? $order->ThoiGianDat->format('H:i - d/m/Y') : '' }}
                </div>
            </div>

            @php
                $firstVe = $order->chiTietVes->first();
                $phim = $firstVe ? $firstVe->lichChieu->phim : null;
                $lich = $firstVe ? $firstVe->lichChieu : null;
                $rap = $lich ? $lich->phongChieu->rapChieu : null;
            @endphp

            @if($phim && $lich)
                <div class="row align-items-center mb-3">
                    <div class="col-md-2 col-3 text-center">
                        <img src="{{ $phim->poster_url }}" alt="{{ $phim->TenPhim }}" class="img-fluid rounded shadow" style="max-height: 110px;">
                    </div>
                    <div class="col-md-10 col-9">
                        <h5 class="text-white font-weight-bold mb-1">{{ $phim->TenPhim }}</h5>
                        <div class="text-muted small mb-1">
                            <i class="fas fa-map-marker-alt text-warning mr-1"></i> {{ $rap->TenRap }} ({{ $lich->phongChieu->TenPhong }})
                        </div>
                        <div class="text-muted small">
                            <i class="far fa-calendar-alt text-warning mr-1"></i> Suất: <strong class="text-white">{{ $lich->ThoiGianBatDau->format('H:i - d/m/Y') }}</strong> | Định dạng: {{ $lich->DinhDang }}
                        </div>
                    </div>
                </div>
            @endif

            <h6 class="text-warning font-weight-bold small text-uppercase mb-2">Chi Tiết Vé Trong Đơn:</h6>
            <div class="row">
                @foreach($order->chiTietVes as $ve)
                    <div class="col-md-4 col-sm-6 mb-2">
                        <div class="p-2 rounded d-flex justify-content-between align-items-center" style="background: rgba(255,255,255,0.03); border: 1px dashed rgba(255,255,255,0.15);">
                            <div>
                                <span class="badge badge-warning font-weight-bold mr-1">{{ $ve->gheNgoi->MaGhe }}</span>
                                <small class="text-white">Loại {{ $ve->LoaiGhe }}</small>
                            </div>

                            @if($ve->TrangThaiSuDung)
                                <span class="badge badge-success small"><i class="fas fa-check"></i> Đã check-in</span>
                            @else
                                <a href="{{ route('thanhtoan.checkin', $ve->ChiTietVeID) }}" class="btn btn-xs btn-outline-warning small py-0 px-2 font-weight-bold">
                                    Check-in
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-right pt-3 border-top mt-3" style="border-color: rgba(255,255,255,0.06) !important;">
                <span class="text-muted mr-2">Tổng thanh toán:</span>
                <span class="h5 font-weight-bold text-warning mb-0">{{ number_format($order->TongTienDonHang, 0, ',', '.') }} đ</span>
            </div>
        </div>
    @empty
        <div class="text-center py-5 rounded" style="background-color: #101438; border: 1px solid #1a2050;">
            <i class="fas fa-history fa-4x text-muted mb-3"></i>
            <h4 class="text-white font-weight-bold">Bạn Chưa Có Giao Dịch Nào</h4>
            <p class="text-muted mb-4">Hãy chọn một bộ phim yêu thích và tiến hành đặt vé ngay hôm nay!</p>
            <a href="{{ route('home.phimdangchieu') }}" class="btn btn-warning px-4 py-2 font-weight-bold">
                <i class="fas fa-film mr-2"></i> KHÁM PHÁ PHIM ĐANG CHIẾU
            </a>
        </div>
    @endforelse
@endsection
