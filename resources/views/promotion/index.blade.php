@extends('layouts.app')

@section('title', 'Voucher & Ưu Đãi Khuyến Mãi - MOVANA Cinema')

@section('content')
<div class="container py-4" style="max-width: 1100px;">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <div>
            <h2 class="font-weight-bold" style="color: #ffeb00;">
                <i class="fas fa-gift mr-2"></i> Kho Voucher & Ưu Đãi Khuyến Mãi
            </h2>
            <p class="text-muted mb-0">Thu thập các mã giảm giá hấp dẫn để sử dụng khi thanh toán đặt vé xem phim</p>
        </div>

        @if(session('APPLIED_VOUCHER_CODE'))
            <div class="alert alert-warning py-2 px-3 mb-0 d-flex align-items-center" style="border-radius: 20px;">
                <i class="fas fa-ticket-alt mr-2 text-dark"></i>
                <span class="text-dark font-weight-bold">
                    Đang lưu mã: <span class="badge badge-dark text-warning p-1 px-2">{{ session('APPLIED_VOUCHER_CODE') }}</span>
                </span>
            </div>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="row">
        @forelse($vouchers as $v)
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow" style="background: linear-gradient(145deg, #121536 0%, #1a1e47 100%); border: 1px solid #232756; border-radius: 12px; overflow: hidden;">
                    <div class="card-body d-flex flex-column justify-content-between p-4">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge badge-warning font-weight-bold px-3 py-2 text-dark" style="font-size: 0.95rem; letter-spacing: 1px; border-radius: 8px;">
                                    <i class="fas fa-tag mr-1"></i> {{ $v->Code }}
                                </span>
                                <span class="badge badge-secondary py-1 px-2">
                                    Còn lại: <strong>{{ $v->Quantity ?? 100 }}</strong> lượt
                                </span>
                            </div>

                            <h4 class="font-weight-bold text-white mb-2">
                                Giảm {{ number_format($v->DiscountAmount, 0, ',', '.') }} VNĐ
                            </h4>

                            <p class="text-light small mb-3">
                                {{ $v->Description ?? 'Áp dụng cho mọi đơn đặt vé tại rạp Movana Cinema trên toàn quốc.' }}
                            </p>

                            <div class="p-2 mb-3 rounded" style="background: rgba(255,255,255,0.05); font-size: 0.85rem;">
                                <div class="text-muted">
                                    <i class="fas fa-info-circle mr-1 text-warning"></i> Đơn tối thiểu: <strong>{{ number_format($v->MinOrderAmount ?? 0, 0, ',', '.') }} VNĐ</strong>
                                </div>
                                @if($v->ExpiryDate)
                                    <div class="text-muted mt-1">
                                        <i class="far fa-calendar-alt mr-1 text-warning"></i> Hạn sử dụng: <strong>{{ \Carbon\Carbon::parse($v->ExpiryDate)->format('d/m/Y') }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div>
                            @if(session('APPLIED_VOUCHER_CODE') === $v->Code)
                                <button class="btn btn-block btn-success font-weight-bold" disabled>
                                    <i class="fas fa-check-double mr-1"></i> ĐÃ LƯU MÃ VOUCHER NÀY
                                </button>
                            @else
                                <form action="{{ route('promotion.claim') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="code" value="{{ $v->Code }}" />
                                    <button type="submit" class="btn btn-block btn-warning font-weight-bold text-dark" style="transition: 0.3s;">
                                        <i class="fas fa-hand-holding-heart mr-1"></i> BẤM LẤY MÃ VOUCHER
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center p-5 rounded" style="background-color: #121536; border-color: #232756; color: #fff;">
                    <i class="fas fa-ticket-alt fa-3x mb-3 text-warning"></i>
                    <h4>Hiện chưa có voucher khuyến mãi khả dụng</h4>
                    <p class="text-muted mb-0">Các chương trình ưu đãi mới sẽ liên tục được cập nhật. Vui lòng quay lại sau!</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
