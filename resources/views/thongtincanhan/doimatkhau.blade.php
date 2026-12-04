@extends('layouts.app')

@section('title', 'Đổi Mật Khẩu')

@section('content')
    <div class="mb-3">
        <a href="{{ route('thongtincanhan.index') }}" class="text-warning">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại thông tin cá nhân
        </a>
    </div>

    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050; max-width: 550px; margin: 30px auto;">
        <h2 class="h4 font-weight-bold text-white mb-4 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
            <i class="fas fa-key text-warning mr-2"></i> ĐỔI MẬT KHẨU TÀI KHOẢN
        </h2>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('thongtincanhan.doimatkhau.post') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Mật khẩu hiện tại <span class="text-danger">*</span></label>
                <input type="password" name="MatKhauCu" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" placeholder="Nhập mật khẩu cũ..." required autofocus>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Mật khẩu mới <span class="text-danger">*</span></label>
                <input type="password" name="MatKhauMoi" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" placeholder="Tối thiểu 4 ký tự..." required>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Xác nhận mật khẩu mới <span class="text-danger">*</span></label>
                <input type="password" name="XacNhanMatKhau" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" placeholder="Nhập lại mật khẩu mới..." required>
            </div>

            <button type="submit" class="btn btn-warning btn-block font-weight-bold py-2 mt-4">
                <i class="fas fa-check mr-1"></i> XÁC NHẬN ĐỔI MẬT KHẨU
            </button>
        </form>
    </div>
@endsection
