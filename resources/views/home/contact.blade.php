@extends('layouts.app')

@section('title', 'Liên Hệ')

@section('content')
    <div class="p-4 p-md-5 rounded mb-5" style="background-color: #101438; border: 1px solid #1a2050;">
        <h1 class="h2 font-weight-bold text-warning mb-4">
            <i class="fas fa-envelope mr-2"></i> Liên Hệ Với MOVANA Cinema
        </h1>

        <div class="row">
            <div class="col-md-6 mb-4">
                <h5 class="text-white font-weight-bold mb-3">Thông Tin Trụ Sở</h5>
                <p class="text-muted mb-2"><i class="fas fa-building text-warning mr-2"></i> <strong>CÔNG TY CỔ PHẦN MOVANA ENTERTAINMENT</strong></p>
                <p class="text-muted mb-2"><i class="fas fa-map-marker-alt text-warning mr-2"></i> 135 Hai Bà Trưng, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh</p>
                <p class="text-muted mb-2"><i class="fas fa-phone-alt text-warning mr-2"></i> Hotline CSKH: <strong>1900 1234</strong> (8:00 - 23:00 hàng ngày)</p>
                <p class="text-muted mb-2"><i class="fas fa-envelope text-warning mr-2"></i> Email hỗ trợ: support@movana.vn</p>
                <p class="text-muted"><i class="fas fa-globe text-warning mr-2"></i> Website: http://localhost/webdatvexemphim</p>
            </div>

            <div class="col-md-6">
                <h5 class="text-white font-weight-bold mb-3">Gửi Tin Nhắn Nhanh</h5>
                <form action="{{ route('feedback.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="text-muted small">Họ và tên</label>
                        <input type="text" name="name" class="form-control" style="background: rgba(255,255,255,0.05); color:#fff; border-color: #27306e;" required value="{{ session('USER_SESSION')['FullName'] ?? '' }}">
                    </div>
                    <div class="form-group">
                        <label class="text-muted small">Email liên hệ</label>
                        <input type="email" name="email" class="form-control" style="background: rgba(255,255,255,0.05); color:#fff; border-color: #27306e;" required>
                    </div>
                    <div class="form-group">
                        <label class="text-muted small">Tiêu đề</label>
                        <input type="text" name="topic" class="form-control" style="background: rgba(255,255,255,0.05); color:#fff; border-color: #27306e;" placeholder="Nội dung cần liên hệ..." required>
                    </div>
                    <div class="form-group">
                        <label class="text-muted small">Tin nhắn</label>
                        <textarea name="content" rows="3" class="form-control" style="background: rgba(255,255,255,0.05); color:#fff; border-color: #27306e;" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning font-weight-bold">
                        <i class="fas fa-paper-plane mr-1"></i> Gửi Tin Nhắn
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
