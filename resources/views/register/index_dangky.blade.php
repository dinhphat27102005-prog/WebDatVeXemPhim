@extends('layouts.app')

@section('title', 'Đăng Ký Tài Khoản')

@section('styles')
<style>
    .auth-card {
        max-width: 550px;
        margin: 30px auto;
        background-color: #101438;
        border: 1px solid #1a2050;
        border-radius: 12px;
        padding: 35px 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.7);
    }
    .auth-input {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid #232756 !important;
        color: #fff !important;
        height: 42px;
        border-radius: 8px;
    }
    .auth-input:focus {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border-color: #ffeb00 !important;
    }
</style>
@endsection

@section('content')
    <div class="auth-card">
        <div class="text-center mb-4">
            <h2 class="h3 font-weight-bold text-white">ĐĂNG KÝ THÀNH VIÊN</h2>
            <p class="text-muted small">Tạo tài khoản để đặt vé và nhận ngay ưu đãi tích điểm</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Tên đăng nhập <span class="text-danger">*</span></label>
                <input type="text" name="username" class="form-control auth-input" placeholder="Ví dụ: nguyenvana" value="{{ old('username') }}" required>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Mật khẩu <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control auth-input" placeholder="Tối thiểu 4 ký tự..." required>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Họ và tên <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control auth-input" placeholder="Ví dụ: Nguyễn Văn A" value="{{ old('name') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Địa chỉ Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control auth-input" placeholder="name@example.com" value="{{ old('email') }}" required>
                </div>

                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Số điện thoại <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control auth-input" placeholder="0901234567" value="{{ old('phone') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Ngày sinh</label>
                <input type="date" name="ngaysinh" class="form-control auth-input" value="{{ old('ngaysinh') }}">
            </div>

            <div class="form-group">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="terms" required checked>
                    <label class="custom-control-label text-muted small" for="terms">
                        Tôi đồng ý với <a href="{{ route('home.chinhsachtichdiem') }}" class="text-warning">Điều khoản sử dụng</a> và chính sách của MOVANA.
                    </label>
                </div>
            </div>

            <button type="submit" class="btn btn-warning btn-block font-weight-bold py-2 mt-4" style="border-radius: 8px;">
                <i class="fas fa-user-plus mr-2"></i> TẠO TÀI KHOẢN
            </button>

            <div class="text-center mt-3">
                <span class="text-muted small">Đã có tài khoản?</span>
                <a href="{{ route('login.index') }}" class="text-warning font-weight-bold ml-1 small">Đăng nhập</a>
            </div>
        </form>
    </div>
@endsection
