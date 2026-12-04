@extends('layouts.app')

@section('title', 'Đăng Nhập')

@section('styles')
<style>
    .auth-card {
        max-width: 480px;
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
        height: 44px;
        border-radius: 8px;
    }
    .auth-input:focus {
        background-color: rgba(255, 255, 255, 0.1) !important;
        border-color: #ffeb00 !important;
        box-shadow: 0 0 10px rgba(255, 235, 0, 0.2);
    }
    .quick-account-btn {
        background: rgba(255, 255, 255, 0.05);
        border: 1px dashed rgba(255, 255, 255, 0.2);
        color: #d0d3ff;
        font-size: 0.8rem;
        padding: 6px 10px;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s;
    }
    .quick-account-btn:hover {
        background: rgba(255, 235, 0, 0.15);
        border-color: #ffeb00;
        color: #ffeb00;
    }
</style>
@endsection

@section('content')
    <div class="auth-card">
        <div class="text-center mb-4">
            <h2 class="h3 font-weight-bold text-white">ĐĂNG NHẬP</h2>
            <p class="text-muted small">Chào mừng bạn quay trở lại với MOVANA Cinema</p>
        </div>

        <form action="{{ route('login.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Tài khoản / Username</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-right-0 text-muted" style="border-color:#232756;">
                            <i class="fas fa-user"></i>
                        </span>
                    </div>
                    <input type="text" name="username" id="inputUsername" class="form-control auth-input border-left-0" 
                           placeholder="Nhập username..." value="{{ old('username', $savedUsername) }}" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Mật khẩu / Password</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-right-0 text-muted" style="border-color:#232756;">
                            <i class="fas fa-lock"></i>
                        </span>
                    </div>
                    <input type="password" name="password" id="inputPassword" class="form-control auth-input border-left-0" 
                           placeholder="Nhập mật khẩu..." value="{{ $savedPassword }}" required>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="ghinho" name="ghinho" value="on" {{ $savedUsername ? 'checked' : '' }}>
                    <label class="custom-control-label text-muted small" for="ghinho">Ghi nhớ tài khoản</label>
                </div>
                <a href="#" class="text-muted small text-decoration-none">Quên mật khẩu?</a>
            </div>

            <button type="submit" class="btn btn-warning btn-block font-weight-bold py-2" style="border-radius: 8px;">
                <i class="fas fa-sign-in-alt mr-2"></i> ĐĂNG NHẬP
            </button>

            <!-- TÀI KHOẢN MẪU DEMO -->
            <div class="mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.1) !important;">
                <p class="text-muted small mb-2 text-center"><i class="fas fa-info-circle mr-1"></i> Chọn nhanh tài khoản demo để trải nghiệm:</p>
                <div class="d-flex justify-content-between gap-2">
                    <button type="button" class="quick-account-btn flex-fill mr-1" onclick="fillAccount('admin', 'admin123')">
                        <i class="fas fa-shield-alt text-danger mr-1"></i> <strong>Admin</strong>
                    </button>
                    <button type="button" class="quick-account-btn flex-fill mr-1" onclick="fillAccount('kh1_long', 'kh123')">
                        <i class="fas fa-user text-warning mr-1"></i> <strong>Khách Hàng</strong>
                    </button>
                    <button type="button" class="quick-account-btn flex-fill" onclick="fillAccount('staff_lan', 'staff123')">
                        <i class="fas fa-headset text-success mr-1"></i> <strong>Nhân Viên</strong>
                    </button>
                </div>
            </div>

            <div class="text-center mt-4">
                <span class="text-muted small">Chưa có tài khoản?</span>
                <a href="{{ route('register.index') }}" class="text-warning font-weight-bold ml-1 small">Đăng ký ngay</a>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    function fillAccount(u, p) {
        document.getElementById('inputUsername').value = u;
        document.getElementById('inputPassword').value = p;
    }
</script>
@endsection
