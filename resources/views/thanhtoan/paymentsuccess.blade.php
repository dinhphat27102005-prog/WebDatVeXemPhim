@extends('layouts.app')

@section('title', 'Đặt Vé Thành Công #' . $donHang->ma_dat_ve)

@section('styles')
<style>
    .success-card {
        max-width: 850px;
        margin: 30px auto;
        background: #101438;
        border: 2px solid #00e676;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 15px 45px rgba(0, 230, 118, 0.15);
    }
    .ticket-item {
        background: rgba(255, 255, 255, 0.04);
        border: 1px dashed rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 15px;
    }
</style>
@endsection

@section('content')
    <div class="success-card text-center">
        <div class="mb-4">
            <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
        </div>

        <h1 class="h3 font-weight-bold text-white mb-2">ĐẶT VÉ VÀ THANH TOÁN THÀNH CÔNG!</h1>
        <p class="text-muted">Cảm ơn bạn đã lựa chọn MOVANA Cinema. Dưới đây là thông tin chi tiết đơn hàng của bạn.</p>

        <div class="d-inline-block px-4 py-2 my-3 rounded" style="background: rgba(255, 235, 0, 0.1); border: 1px solid #ffeb00;">
            MÃ ĐƠN HÀNG: <strong class="text-warning h5 mb-0 font-weight-bold">{{ $donHang->ma_dat_ve }}</strong>
        </div>

        @php
            $firstTicket = $donHang->chiTietVes->first();
            $phim = $firstTicket ? $firstTicket->lichChieu->phim : null;
            $lich = $firstTicket ? $firstTicket->lichChieu : null;
            $rap = $lich ? $lich->phongChieu->rapChieu : null;
        @endphp

        @if($phim && $lich)
            <div class="text-left mt-4 p-4 rounded" style="background: #161b47; border: 1px solid #232a68;">
                <div class="row align-items-center">
                    <div class="col-md-3 text-center mb-3 mb-md-0">
                        <img src="{{ $phim->poster_url }}" alt="{{ $phim->TenPhim }}" class="img-fluid rounded shadow" style="max-height: 160px;">
                    </div>
                    <div class="col-md-9">
                        <h4 class="text-warning font-weight-bold mb-2">{{ $phim->TenPhim }}</h4>
                        <div class="text-muted mb-1"><i class="fas fa-map-marker-alt text-warning mr-2"></i> <strong>{{ $rap->TenRap }}</strong> ({{ $lich->phongChieu->TenPhong }})</div>
                        <div class="text-muted mb-1"><i class="far fa-calendar-alt text-warning mr-2"></i> Suất chiếu: <strong class="text-white">{{ $lich->ThoiGianBatDau->format('H:i - d/m/Y') }}</strong></div>
                        <div class="text-muted mb-1"><i class="fas fa-couch text-warning mr-2"></i> Vị trí ghế: <strong class="text-white">{{ $donHang->chiTietVes->pluck('gheNgoi.MaGhe')->join(', ') }}</strong></div>
                        <div class="text-muted"><i class="fas fa-money-bill-wave text-warning mr-2"></i> Tổng thanh toán: <strong class="text-success h6 font-weight-bold">{{ number_format($donHang->TongTienDonHang, 0, ',', '.') }} đ</strong></div>
                    </div>
                </div>
            </div>
        @endif

        <!-- DANH SÁCH VÉ & NÚT CHECK-IN -->
        <h5 class="text-white font-weight-bold text-left mt-4 mb-3">
            <i class="fas fa-ticket-alt text-warning mr-2"></i> Danh Sách Vé Chi Tiết ({{ $donHang->chiTietVes->count() }} vé)
        </h5>

        @foreach($donHang->chiTietVes as $ve)
            <div class="ticket-item text-left d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <span class="badge badge-warning font-weight-bold mr-2">Ghế: {{ $ve->gheNgoi->MaGhe }}</span>
                    <span class="text-white font-weight-bold mr-2">Loại: {{ $ve->LoaiGhe }}</span>
                    <span class="text-muted small">Mã vé: #{{ $ve->ChiTietVeID }}</span>
                </div>

                <div class="mt-2 mt-md-0">
                    @if($ve->TrangThaiSuDung)
                        <span class="badge badge-success px-3 py-2 font-weight-bold">
                            <i class="fas fa-check mr-1"></i> ĐÃ CHECK-IN
                        </span>
                    @else
                        <a href="{{ route('thanhtoan.checkin', $ve->ChiTietVeID) }}" class="btn btn-sm btn-outline-warning font-weight-bold">
                            <i class="fas fa-qrcode mr-1"></i> Check-in Vé Tại Rạp
                        </a>
                    @endif
                </div>
            </div>
        @endforeach

        <!-- BUTTONS -->
        <div class="d-flex justify-content-center gap-3 mt-4 flex-wrap">
            <a href="{{ route('home.phimdangchieu') }}" class="btn btn-warning px-4 py-2 font-weight-bold mr-2">
                <i class="fas fa-home mr-1"></i> VỀ TRANG CHỦ
            </a>
            <a href="{{ route('lichsu.datve') }}" class="btn btn-outline-light px-4 py-2 font-weight-bold">
                <i class="fas fa-history mr-1"></i> LỊCH SỬ GIAO DỊCH
            </a>
        </div>
    </div>
@endsection
