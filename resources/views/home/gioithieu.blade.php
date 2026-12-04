@extends('layouts.app')

@section('title', 'Giới Thiệu Về MOVANA Cinema')

@section('content')
    <div class="p-4 p-md-5 rounded mb-5" style="background-color: #101438; border: 1px solid #1a2050;">
        <h1 class="h2 font-weight-bold text-warning mb-4">
            <i class="fas fa-film mr-2"></i> Câu Chuyện Về MOVANA Cinema
        </h1>

        <p class="lead text-white" style="line-height: 1.8;">
            Chào mừng bạn đến với <strong>MOVANA Cinema</strong> – Hệ thống cụm rạp chiếu phim hiện đại hàng đầu với chất lượng âm thanh vòm Dolby Atmos, màn chiếu Laser 4K sắc nét và không gian trải nghiệm đẳng cấp quốc tế.
        </p>

        <hr style="border-color: rgba(255,255,255,0.1);" class="my-4">

        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="p-4 rounded h-100" style="background: rgba(255,255,255,0.03); border-left: 3px solid #ffeb00;">
                    <h5 class="text-warning font-weight-bold"><i class="fas fa-video mr-2"></i> Công Nghệ Chiếu Hiện Đại</h5>
                    <p class="text-muted small mb-0">Hệ thống máy chiếu Laser RGB tiên tiến cùng màn hình khổng lồ, tái hiện hình ảnh sống động chân thực đến từng khung hình.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4 rounded h-100" style="background: rgba(255,255,255,0.03); border-left: 3px solid #00e676;">
                    <h5 class="text-success font-weight-bold"><i class="fas fa-couch mr-2"></i> Ghế Ngồi Sang Trọng</h5>
                    <p class="text-muted small mb-0">Ghế bọc da cao cấp, khoảng cách hàng ghế rộng rãi cùng hệ thống ghế đôi Sweetbox lãng mạn cho các cặp đôi.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="p-4 rounded h-100" style="background: rgba(255,255,255,0.03); border-left: 3px solid #00b0ff;">
                    <h5 class="text-info font-weight-bold"><i class="fas fa-bolt mr-2"></i> Đặt Vé Nhanh Chóng</h5>
                    <p class="text-muted small mb-0">Hệ thống đặt vé trực tuyến trên nền tảng Laragon PHP & MySQL tối ưu, chọn ghế tức thì, thanh toán an toàn tiện lợi.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
