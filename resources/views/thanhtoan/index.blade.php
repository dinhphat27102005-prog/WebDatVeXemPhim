@extends('layouts.app')

@section('title', 'Thanh Toán Vé Phim')

@section('styles')
<style>
    .checkout-card {
        background: #101438;
        border: 1px solid rgba(249, 224, 0, 0.2);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
        padding: 30px;
        border-radius: 14px;
        height: 100%;
    }
    .page-title {
        color: #f9e000;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-size: 1.8rem;
        text-align: center;
        margin-bottom: 25px;
    }
    .countdown-box {
        background: rgba(249, 224, 0, 0.08);
        border: 1px solid #f9e000;
        color: #f9e000;
        padding: 8px 25px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-flex;
        align-items: center;
        margin-bottom: 30px;
    }
    .info-row {
        color: #cbd0f7;
        margin-bottom: 12px;
        font-size: 0.95rem;
    }
    .info-row i {
        color: #f9e000;
        width: 25px;
        text-align: center;
    }
    .seat-badge {
        background: #f9e000;
        color: #000;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 800;
        font-size: 0.85rem;
        display: inline-block;
        margin: 2px;
    }
    .payment-option {
        border: 1px solid #232a68;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: 0.2s;
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.02);
    }
    .payment-option:hover, .payment-option.active {
        border-color: #ffeb00;
        background: rgba(255, 235, 0, 0.06);
    }
    .payment-option input {
        margin-right: 12px;
        accent-color: #ffeb00;
        width: 18px;
        height: 18px;
    }
</style>
@endsection

@section('content')
    <h1 class="page-title">XÁC NHẬN & THANH TOÁN VÉ PHIM</h1>

    <!-- COUNTDOWN TIMER -->
    <div class="text-center">
        <div class="countdown-box" id="timerBox">
            <i class="far fa-clock mr-2"></i> Thời gian giữ ghế: <span id="countdownTimer" class="ml-2 font-weight-bold">03:00</span>
        </div>
    </div>

    <div class="row">
        <!-- LEFT: THÔNG TIN VÉ & ƯU ĐÃI -->
        <div class="col-lg-6 mb-4">
            <div class="checkout-card">
                <h4 class="text-white font-weight-bold text-uppercase border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.1) !important;">
                    <i class="fas fa-film text-warning mr-2"></i> Thông Tin Đặt Vé
                </h4>

                <h3 class="h4 font-weight-bold text-warning mb-3">{{ $lich->phim->TenPhim }}</h3>

                <div class="info-row">
                    <i class="fas fa-map-marker-alt"></i> Rạp chiếu: <strong>{{ $lich->phongChieu->rapChieu->TenRap }}</strong>
                </div>
                <div class="info-row">
                    <i class="fas fa-door-open"></i> Phòng chiếu: <strong>{{ $lich->phongChieu->TenPhong }}</strong>
                </div>
                <div class="info-row">
                    <i class="far fa-calendar-alt"></i> Suất chiếu: <strong class="text-white">{{ $lich->ThoiGianBatDau->format('H:i - d/m/Y') }}</strong>
                </div>
                <div class="info-row">
                    <i class="fas fa-tv"></i> Định dạng: <span class="badge badge-secondary">{{ $lich->DinhDang }} Phụ đề</span>
                </div>

                <div class="info-row mt-3">
                    <i class="fas fa-couch"></i> Ghế đã chọn ({{ $danhSachGhe->count() }} ghế):
                    <div class="mt-2">
                        @foreach($danhSachGhe as $seat)
                            <span class="seat-badge">{{ $seat->MaGhe }} ({{ $seat->LoaiGhe }})</span>
                        @endforeach
                    </div>
                </div>

                <hr style="border-color: rgba(255,255,255,0.1);" class="my-4">

                <!-- VOUCHER SECTION -->
                <div class="mb-4">
                    <h6 class="text-warning font-weight-bold text-uppercase mb-2">
                        <i class="fas fa-gift mr-1"></i> Mã Giảm Giá / Voucher
                    </h6>
                    <form action="{{ route('thanhtoan.chonvoucher') }}" method="POST" class="d-flex align-items-center">
                        @csrf
                        <input type="hidden" name="lichChieuId" value="{{ $lich->LichChieuID }}">
                        <input type="hidden" name="lockedSeatIds" value="{{ $lockedSeatIds }}">

                        <select name="selectedVoucherCode" class="form-control mr-2" style="background:#171d4d; color:#fff; border-color: #ffeb00;">
                            <option value="NONE">-- Chọn mã voucher ưu đãi --</option>
                            @foreach($availableVouchers as $v)
                                <option value="{{ $v->Code }}" {{ $appliedVoucherCode === $v->Code ? 'selected' : '' }}>
                                    {{ $v->Code }} - Giảm {{ number_format($v->DiscountAmount, 0, ',', '.') }} đ ({{ $v->Description }})
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-warning font-weight-bold">Áp dụng</button>
                    </form>
                </div>

                <!-- TÍCH ĐIỂM THÀNH VIÊN SECTION -->
                <div class="p-3 rounded mb-4" style="background: rgba(255,255,255,0.03); border: 1px solid #232a68;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-warning font-weight-bold text-uppercase small"><i class="fas fa-star mr-1"></i> Điểm Thành Viên</span>
                        <span class="text-white font-weight-bold">{{ number_format($diemThanhVien) }} điểm</span>
                    </div>

                    @if($diemThanhVien >= 20)
                        <div class="custom-control custom-checkbox mt-2">
                            <input type="checkbox" class="custom-control-input" id="checkDungDiem" onchange="togglePointDiscount()">
                            <label class="custom-control-label text-white small" for="checkDungDiem">
                                Sử dụng điểm tích lũy để thanh toán (Giảm tối đa <strong>{{ number_format(min($diemThanhVien * 1000, $tongTien)) }} đ</strong>)
                            </label>
                        </div>
                    @else
                        <div class="text-muted small mt-1">
                            <i class="fas fa-info-circle mr-1 text-secondary"></i> Bạn cần tối thiểu 20 điểm để quy đổi giảm giá vé (1 điểm = 1.000 đ).
                        </div>
                    @endif
                </div>

                <!-- TỔNG TIỀN THANH TOÁN -->
                <div class="p-3 rounded" style="background: #171d4d; border-left: 4px solid #ffeb00;">
                    <div class="d-flex justify-content-between mb-1 small text-muted">
                        <span>Tạm tính vé:</span>
                        <span class="text-white font-weight-bold">{{ number_format($tongTienGoc, 0, ',', '.') }} đ</span>
                    </div>
                    @if($voucherDiscount > 0)
                        <div class="d-flex justify-content-between mb-1 small text-success">
                            <span>Giảm giá Voucher ({{ $appliedVoucherCode }}):</span>
                            <span>-{{ number_format($voucherDiscount, 0, ',', '.') }} đ</span>
                        </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2 small text-success" id="rowPointDiscount" style="display: none !important;">
                        <span>Giảm giá điểm thành viên:</span>
                        <span id="labelPointDiscount">-0 đ</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-2" style="border-color: rgba(255,255,255,0.1) !important;">
                        <span class="text-uppercase font-weight-bold text-white">Tổng cộng:</span>
                        <span class="h4 text-warning font-weight-bold mb-0" id="finalTotalDisplay">
                            {{ number_format($tongTien, 0, ',', '.') }} đ
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: PHƯƠNG THỨC THANH TOÁN & OTP -->
        <div class="col-lg-6 mb-4">
            <div class="checkout-card">
                <h4 class="text-white font-weight-bold text-uppercase border-bottom pb-3 mb-4" style="border-color: rgba(255,255,255,0.1) !important;">
                    <i class="fas fa-credit-card text-warning mr-2"></i> Phương Thức Thanh Toán
                </h4>

                <form action="{{ route('thanhtoan.process') }}" method="POST" id="paymentProcessForm">
                    @csrf
                    <input type="hidden" name="lichChieuId" value="{{ $lich->LichChieuID }}">
                    <input type="hidden" name="lockedSeatIds" value="{{ $lockedSeatIds }}">
                    <input type="hidden" name="dungDiem" id="hiddenDungDiem" value="0">

                    <!-- PAYMENT METHODS -->
                    <label class="payment-option active">
                        <input type="radio" name="paymentMethod" value="ATM / Internet Banking" checked>
                        <i class="fas fa-university text-warning mr-3 fa-lg"></i>
                        <div>
                            <strong class="text-white d-block">ATM Nội Địa / Internet Banking / VNPAY-QR</strong>
                            <small class="text-muted">Chuyển tới cổng VNPay - hỗ trợ tất cả ngân hàng tại Việt Nam</small>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="paymentMethod" value="Ví Điện Tử MoMo">
                        <i class="fas fa-wallet text-danger mr-3 fa-lg"></i>
                        <div>
                            <strong class="text-white d-block">Ví Điện Tử MoMo</strong>
                            <small class="text-muted">Chuyển tới cổng MoMo - quét mã QR bằng ứng dụng MoMo</small>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="paymentMethod" value="Thẻ Quốc Tế Visa / Mastercard">
                        <i class="fab fa-cc-visa text-info mr-3 fa-lg"></i>
                        <div>
                            <strong class="text-white d-block">Thẻ Quốc Tế Visa / MasterCard / JCB</strong>
                            <small class="text-muted">Thanh toán qua VNPay - bảo mật chuẩn 3D-Secure</small>
                        </div>
                    </label>

                    <!-- OTP AUTHENTICATION -->
                    <div class="mt-4 p-3 rounded" style="background: rgba(255,255,255,0.03); border: 1px solid #2a3375;">
                        <h6 class="text-warning font-weight-bold text-uppercase mb-2">
                            <i class="fas fa-shield-alt mr-1"></i> Xác Thực Mã OTP 6 Số
                        </h6>
                        <p class="text-muted small mb-3">
                            Bấm nút <strong>LẤY MÃ OTP</strong> để nhận mã bảo mật gửi đến email hoặc hiển thị ngay trên hệ thống.
                        </p>

                        <div class="input-group mb-2">
                            <input type="text" name="otpCode" id="inputOtpCode" class="form-control text-center font-weight-bold" 
                                   placeholder="Nhập 6 số OTP..." maxlength="6" style="background:#171d4d; color:#fff; border-color: #ffeb00; font-size: 1.2rem; letter-spacing: 4px;" required>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-warning font-weight-bold" id="btnGetOtp" onclick="requestOtp()">
                                    <i class="fas fa-paper-plane mr-1"></i> LẤY MÃ OTP
                                </button>
                            </div>
                        </div>
                        <div id="otpStatusMsg" class="small mt-2"></div>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                        <button type="submit" class="btn btn-warning btn-block font-weight-bold py-3 mb-2" style="font-size: 1.1rem; border-radius: 8px;">
                            <i class="fas fa-lock mr-2"></i> XÁC NHẬN & CHUYỂN TỚI CỔNG THANH TOÁN
                        </button>
                        <p class="text-muted small text-center mb-3">
                            <i class="fas fa-shield-alt text-success mr-1"></i>
                            Giao dịch được xử lý bởi cổng VNPay / MoMo (môi trường Sandbox). MOVANA không lưu thông tin thẻ của bạn.
                        </p>
                    </div>
                </form>

                <!-- HỦY GIAO DỊCH -->
                <form action="{{ route('thanhtoan.cancel') }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy giao dịch này?')">
                    @csrf
                    <input type="hidden" name="lichChieuId" value="{{ $lich->LichChieuID }}">
                    <input type="hidden" name="lockedSeatIds" value="{{ $lockedSeatIds }}">
                    <button type="submit" class="btn btn-outline-danger btn-block btn-sm py-2">
                        <i class="fas fa-times-circle mr-1"></i> HỦY GIAO DỊCH & CHỌN LẠI GHẾ
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Countdown Timer logic
    var totalSeconds = {{ $soGiayConLai }};
    var timerElement = document.getElementById('countdownTimer');

    function updateTimerDisplay() {
        if (totalSeconds <= 0) {
            timerElement.textContent = "00:00 (Hết hạn)";
            document.getElementById('timerBox').style.borderColor = "#ff3333";
            document.getElementById('timerBox').style.color = "#ff3333";
            alert("Đã hết thời gian giữ ghế (3 phút)! Ghế sẽ được nhả để người khác chọn.");
            window.location.href = "{{ route('datve.chonsuat', $lich->PhimID) }}";
            return;
        }

        var minutes = Math.floor(totalSeconds / 60);
        var seconds = totalSeconds % 60;
        timerElement.textContent = 
            (minutes < 10 ? "0" + minutes : minutes) + ":" + 
            (seconds < 10 ? "0" + seconds : seconds);

        totalSeconds--;
        setTimeout(updateTimerDisplay, 1000);
    }
    updateTimerDisplay();

    // Toggle Payment Options radio styling
    $('.payment-option').on('click', function () {
        $('.payment-option').removeClass('active');
        $(this).addClass('active');
    });

    // Toggle Member Point Discount
    var baseTotal = {{ $tongTien }};
    var availablePoints = {{ $diemThanhVien }};

    function togglePointDiscount() {
        var isChecked = $('#checkDungDiem').is(':checked');
        $('#hiddenDungDiem').val(isChecked ? "1" : "0");

        if (isChecked && availablePoints >= 20) {
            var maxDiscount = availablePoints * 1000;
            var actualDiscount = Math.min(maxDiscount, baseTotal);
            var newTotal = Math.max(0, baseTotal - actualDiscount);

            $('#rowPointDiscount').show();
            $('#labelPointDiscount').text('-' + actualDiscount.toLocaleString('vi-VN') + ' đ');
            $('#finalTotalDisplay').text(newTotal.toLocaleString('vi-VN') + ' đ');
        } else {
            $('#rowPointDiscount').hide();
            $('#finalTotalDisplay').text(baseTotal.toLocaleString('vi-VN') + ' đ');
        }
    }

    // Request OTP via AJAX
    function requestOtp() {
        var btn = $('#btnGetOtp');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Đang gửi...');
        $('#otpStatusMsg').html('');

        $.ajax({
            url: "{{ route('thanhtoan.sendotp') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function (res) {
                if (res.success) {
                    var html = `<span class="text-success"><i class="fas fa-check-circle"></i> ${res.message}</span>`;
                    if (res.otp) {
                        $('#inputOtpCode').val(res.otp);
                        html += ` <strong class="text-warning font-weight-bold ml-1">(Đã tự động điền)</strong>`;
                    }
                    $('#otpStatusMsg').html(html);

                    // Countdown 30s before re-send
                    var cd = 30;
                    var timer = setInterval(function () {
                        cd--;
                        if (cd > 0) {
                            btn.text(`Gửi lại (${cd}s)`);
                        } else {
                            clearInterval(timer);
                            btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> LẤY MÃ OTP');
                        }
                    }, 1000);
                } else {
                    $('#otpStatusMsg').html(`<span class="text-danger"><i class="fas fa-exclamation-circle"></i> ${res.message}</span>`);
                    btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> LẤY MÃ OTP');
                }
            },
            error: function () {
                $('#otpStatusMsg').html('<span class="text-danger">Không thể gửi yêu cầu OTP. Vui lòng thử lại!</span>');
                btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> LẤY MÃ OTP');
            }
        });
    }
</script>
@endsection
