@extends('layouts.app')

@section('title', 'Chính Sách Tích Điểm & Ưu Đãi')

@section('content')
    <div class="p-4 p-md-5 rounded mb-5" style="background-color: #101438; border: 1px solid #1a2050;">
        <h1 class="h2 font-weight-bold text-warning mb-4">
            <i class="fas fa-star mr-2"></i> Chương Trình Khách Hàng Thân Thiết MOVANA
        </h1>

        <p class="text-white" style="line-height: 1.8;">
            Tham gia chương trình Thành viên MOVANA để tích lũy điểm thưởng và nhận các ưu đãi giảm giá độc quyền cho mỗi lần xem phim!
        </p>

        <div class="row mt-4">
            <div class="col-md-6 mb-4">
                <div class="p-4 rounded h-100" style="background: rgba(255,255,255,0.03); border: 1px solid #28306b;">
                    <h4 class="text-warning font-weight-bold mb-3"><i class="fas fa-coins mr-2"></i> Cách Thức Tích Điểm</h4>
                    <ul class="text-muted" style="line-height: 2;">
                        <li><strong class="text-white">Ghế Thường:</strong> Tích lũy <span class="badge badge-warning">1 điểm / vé</span></li>
                        <li><strong class="text-white">Ghế VIP:</strong> Tích lũy <span class="badge badge-warning">2 điểm / vé</span></li>
                        <li><strong class="text-white">Ghế Đôi:</strong> Tích lũy <span class="badge badge-warning">3 điểm / cặp vé</span></li>
                        <li>Điểm được cộng tự động ngay sau khi đơn hàng thanh toán thành công.</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="p-4 rounded h-100" style="background: rgba(255,255,255,0.03); border: 1px solid #28306b;">
                    <h4 class="text-success font-weight-bold mb-3"><i class="fas fa-gift mr-2"></i> Quy Đổi Điểm Thưởng</h4>
                    <ul class="text-muted" style="line-height: 2;">
                        <li><strong class="text-white">Giá trị quy đổi:</strong> <span class="text-success font-weight-bold">1 điểm = 1.000 VNĐ</span> giảm giá trực tiếp vào tiền vé.</li>
                        <li><strong class="text-white">Điều kiện sử dụng:</strong> Áp dụng khi quý khách tích lũy từ <span class="badge badge-success">20 điểm trở lên</span>.</li>
                        <li>Tích chọn vào ô <em>"Sử dụng điểm thành viên"</em> tại màn hình Thanh toán để khấu trừ trực tiếp.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            @if(!session()->has('USER_SESSION'))
                <a href="{{ route('register.index') }}" class="btn btn-warning px-4 py-2 font-weight-bold">
                    <i class="fas fa-user-plus mr-1"></i> ĐĂNG KÝ THÀNH VIÊN NGAY
                </a>
            @else
                <a href="{{ route('thongtincanhan.index') }}" class="btn btn-outline-warning px-4 py-2 font-weight-bold">
                    <i class="fas fa-id-card mr-1"></i> XEM ĐIỂM TÍCH LŨY CỦA BẠN
                </a>
            @endif
        </div>
    </div>
@endsection
