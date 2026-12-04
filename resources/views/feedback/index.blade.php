@extends('layouts.app')

@section('title', 'Trung Tâm Phản Hồi & Khiếu Nại - MOVANA Cinema')

@section('content')
<div class="container py-4" style="max-width: 980px;">
    <div class="mb-4">
        <h2 class="font-weight-bold" style="color: #ffeb00;">
            <i class="fas fa-headset mr-2"></i> Trung Tâm Phản Hồi & Đóng Góp Ý Kiến
        </h2>
        <p class="text-muted">Chúng tôi luôn lắng nghe ý kiến của bạn để nâng cao chất lượng dịch vụ và trải nghiệm xem phim</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Gửi ý kiến mới -->
    <div class="card mb-5 shadow" style="background: linear-gradient(145deg, #121536 0%, #1a1e47 100%); border: 1px solid #232756; border-radius: 12px;">
        <div class="card-header bg-transparent border-bottom" style="border-color: #232756 !important;">
            <h5 class="font-weight-bold text-warning mb-0">
                <i class="fas fa-paper-plane mr-2"></i> Gửi Yêu Cầu Hoặc Phản Hồi
            </h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('feedback.submit') }}" method="POST">
                @csrf
                @php
                    $loggedUser = session('USER_SESSION');
                @endphp
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label class="text-light font-weight-bold">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" style="background-color: #0c0e29; border: 1px solid #232756; color: #fff;" 
                               placeholder="Nguyễn Văn A" value="{{ old('name', $loggedUser['FullName'] ?? '') }}" required />
                    </div>
                    <div class="form-group col-md-6">
                        <label class="text-light font-weight-bold">Email liên hệ <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control" style="background-color: #0c0e29; border: 1px solid #232756; color: #fff;" 
                               placeholder="email@example.com" value="{{ old('email', $loggedUser['Email'] ?? '') }}" required />
                    </div>
                </div>

                <div class="form-group">
                    <label class="text-light font-weight-bold">Chủ đề góp ý <span class="text-danger">*</span></label>
                    <select name="topic" class="form-control" style="background-color: #0c0e29; border: 1px solid #232756; color: #fff;" required>
                        <option value="Chất lượng phòng chiếu" {{ old('topic') == 'Chất lượng phòng chiếu' ? 'selected' : '' }}>Chất lượng phòng chiếu & Âm thanh</option>
                        <option value="Dịch vụ hỗ trợ đặt vé" {{ old('topic') == 'Dịch vụ hỗ trợ đặt vé' ? 'selected' : '' }}>Dịch vụ hỗ trợ đặt vé & Thanh toán</option>
                        <option value="Thái độ phục vụ nhân viên" {{ old('topic') == 'Thái độ phục vụ nhân viên' ? 'selected' : '' }}>Thái độ phục vụ nhân viên tại rạp</option>
                        <option value="Bắp nước & Vệ sinh" {{ old('topic') == 'Bắp nước & Vệ sinh' ? 'selected' : '' }}>Bắp nước & Vệ sinh cụm rạp</option>
                        <option value="Góp ý khác" {{ old('topic') == 'Góp ý khác' ? 'selected' : '' }}>Góp ý cải tiến khác</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="text-light font-weight-bold">Nội dung chi tiết <span class="text-danger">*</span></label>
                    <textarea name="content" rows="4" class="form-control" style="background-color: #0c0e29; border: 1px solid #232756; color: #fff;" 
                              placeholder="Vui lòng cung cấp chi tiết sự cố hoặc phản hồi của bạn..." required>{{ old('content') }}</textarea>
                </div>

                <button type="submit" class="btn btn-warning px-4 py-2 font-weight-bold text-dark">
                    <i class="fas fa-paper-plane mr-2"></i> Gửi Phản Hồi Ngay
                </button>
            </form>
        </div>
    </div>

    <!-- Danh sách ý kiến đóng góp gần đây -->
    <h4 class="font-weight-bold text-white mb-3">
        <i class="fas fa-comments mr-2 text-warning"></i> Các Phản Hồi Đã Tiếp Nhận
    </h4>

    <div class="feedback-list">
        @if(!empty($feedbacks) && count($feedbacks) > 0)
            @foreach($feedbacks as $fb)
                <div class="card mb-3 shadow-sm" style="background-color: #121536; border: 1px solid #232756; border-radius: 10px;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                            <div>
                                <strong class="text-warning mr-2"><i class="fas fa-user-circle mr-1"></i> {{ $fb['Name'] }}</strong>
                                <span class="badge badge-secondary px-2 py-1">{{ $fb['Topic'] }}</span>
                            </div>
                            <small class="text-muted">
                                <i class="far fa-clock mr-1"></i> {{ $fb['CreatedAt'] ?? now()->format('Y-m-d H:i:s') }}
                            </small>
                        </div>
                        <p class="text-light mb-0" style="font-size: 0.95rem;">
                            {{ $fb['Content'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-secondary text-center p-4">
                Chưa có phản hồi nào được ghi nhận.
            </div>
        @endif
    </div>
</div>
@endsection
