@extends('layouts.app')

@section('title', 'Thông Tin Cá Nhân')

@section('content')
    <div class="mb-4">
        <a href="{{ route('home.phimdangchieu') }}" class="text-warning mb-2 d-inline-block">
            <i class="fas fa-arrow-left mr-1"></i> Trang chủ
        </a>
        <h1 class="h3 font-weight-bold text-white mb-1">
            <i class="fas fa-id-card text-warning mr-2"></i> THÔNG TIN TÀI KHOẢN & HỒ SƠ
        </h1>
    </div>

    <div class="row">
        <!-- PROFILE SUMMARY -->
        <div class="col-md-4 mb-4">
            <div class="p-4 rounded text-center h-100" style="background-color: #101438; border: 1px solid #1a2050;">
                <div class="mb-3">
                    <i class="fas fa-user-circle fa-5x text-warning"></i>
                </div>
                <h4 class="text-white font-weight-bold mb-1">{{ $user->Name }}</h4>
                <div class="badge badge-warning px-3 py-1 mb-3 font-weight-bold">{{ $user->nhom->Name ?? 'Thành viên' }}</div>

                <div class="p-3 rounded mb-4" style="background: rgba(255, 235, 0, 0.08); border: 1px solid #ffeb00;">
                    <div class="small text-muted text-uppercase font-weight-bold">Điểm Thưởng Tích Lũy</div>
                    <div class="h3 font-weight-bold text-warning my-1">{{ number_format($khachHang->DiemThanhVien ?? 0) }} điểm</div>
                    <div class="small text-muted">Tương đương {{ number_format(($khachHang->DiemThanhVien ?? 0) * 1000) }} đ giảm giá</div>
                </div>

                <a href="{{ route('thongtincanhan.doimatkhau') }}" class="btn btn-outline-warning btn-block font-weight-bold">
                    <i class="fas fa-key mr-1"></i> Đổi Mật Khẩu
                </a>
            </div>
        </div>

        <!-- PROFILE UPDATE FORM -->
        <div class="col-md-8 mb-4">
            <div class="p-4 rounded h-100" style="background-color: #101438; border: 1px solid #1a2050;">
                <h4 class="text-white font-weight-bold mb-4 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                    <i class="fas fa-edit text-warning mr-2"></i> Cập Nhật Thông Tin Cá Nhân
                </h4>

                <form action="{{ route('thongtincanhan.capnhat') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="text-muted small font-weight-bold">Tên đăng nhập (Username)</label>
                        <input type="text" class="form-control" style="background: rgba(255,255,255,0.03); color:#888; border-color:#28306e;" value="{{ $user->UserName }}" readonly>
                        <small class="text-muted font-italic">Tên đăng nhập không thể thay đổi.</small>
                    </div>

                    <div class="form-group">
                        <label class="text-muted small font-weight-bold">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="TenDayDu" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('TenDayDu', $khachHang->TenDayDu ?? $user->Name) }}" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-muted small font-weight-bold">Địa chỉ Email</label>
                            <input type="email" class="form-control" style="background: rgba(255,255,255,0.03); color:#888; border-color:#28306e;" value="{{ $khachHang->Email ?? '' }}" readonly>
                            <small class="text-muted font-italic">Email dùng để nhận mã vé & OTP.</small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="text-muted small font-weight-bold">Số điện thoại <span class="text-danger">*</span></label>
                            <input type="text" name="SoDienThoai" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('SoDienThoai', $khachHang->SoDienThoai ?? '') }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="text-muted small font-weight-bold">Ngày sinh</label>
                        <input type="date" name="Ngaysinh" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('Ngaysinh', $khachHang && $khachHang->Ngaysinh ? date('Y-m-d', strtotime($khachHang->Ngaysinh)) : '') }}">
                    </div>

                    <button type="submit" class="btn btn-warning px-4 py-2 font-weight-bold mt-2">
                        <i class="fas fa-save mr-1"></i> LƯU THAY ĐỔI
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
