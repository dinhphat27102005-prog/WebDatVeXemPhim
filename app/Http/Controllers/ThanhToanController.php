<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Models\LichChieu;
use App\Models\GheNgoi;
use App\Models\TienVe;
use App\Models\KhachHang;
use App\Models\DonDatVe;
use App\Models\ChiTietVe;
use App\Models\KhoaGheTamThoi;
use App\Models\Voucher;
use App\Models\NhatKyHoatDong;
use App\Services\VnPayService;
use App\Services\MoMoService;

class ThanhToanController extends Controller
{
    public function index(Request $request)
    {
        if (!session()->has('USER_SESSION')) {
            return redirect()->route('login.index')->with('error', 'Vui lòng đăng nhập!');
        }

        $lichChieuId = $request->input('lichChieuId');
        $lockedSeatIdsStr = $request->input('lockedSeatIds', '');

        $lich = LichChieu::with(['phim', 'phongChieu.rapChieu'])->findOrFail($lichChieuId);

        $seatIds = array_filter(array_map('intval', explode(',', $lockedSeatIdsStr)));
        if (empty($seatIds)) {
            return redirect()->route('datve.chonsuat', ['idPhim' => $lich->PhimID])
                ->with('error', 'Chưa có ghế nào được chọn!');
        }

        $seats = GheNgoi::whereIn('GheID', $seatIds)->get();
        $prices = TienVe::pluck('GiaTien', 'LoaiGhe')->toArray();

        $danhSachGheHienThi = $seats->map(function ($s) use ($prices) {
            $s->GiaTien = $prices[$s->LoaiGhe] ?? 95000;
            return $s;
        });

        $tongTienGoc = $danhSachGheHienThi->sum('GiaTien');

        // Check countdown timer
        $now = now();
        $lock = KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
            ->whereIn('GheID', $seatIds)
            ->orderBy('ThoiGianHetHan', 'desc')
            ->first();

        $soGiayConLai = 180;
        if ($lock && $lock->ThoiGianHetHan > $now) {
            $soGiayConLai = $now->diffInSeconds($lock->ThoiGianHetHan, false);
        }

        // Customer info
        $userSession = session('USER_SESSION');
        $khachHang = KhachHang::where('UserID', $userSession['UserID'])->first();
        $diemThanhVien = $khachHang ? $khachHang->DiemThanhVien : 0;

        // Voucher handling
        $voucherDiscount = 0;
        $appliedCode = session('APPLIED_VOUCHER_CODE');
        if (!empty($appliedCode)) {
            $voucher = Voucher::where('Code', $appliedCode)->where('IsActive', 1)->first();
            if ($voucher) {
                $voucherDiscount = $voucher->DiscountAmount;
            }
        }

        $tongTienSauGiam = max(0, $tongTienGoc - $voucherDiscount);

        // Vouchers available
        $availableVouchers = Voucher::where('IsActive', 1)->get();

        return view('thanhtoan.index', [
            'lich' => $lich,
            'lockedSeatIds' => $lockedSeatIdsStr,
            'danhSachGhe' => $danhSachGheHienThi,
            'danhSachTenGhe' => $danhSachGheHienThi->pluck('MaGhe')->join(', '),
            'tongTienGoc' => $tongTienGoc,
            'voucherDiscount' => $voucherDiscount,
            'appliedVoucherCode' => $appliedCode,
            'tongTien' => $tongTienSauGiam,
            'soGiayConLai' => max(0, $soGiayConLai),
            'diemThanhVien' => $diemThanhVien,
            'availableVouchers' => $availableVouchers
        ]);
    }

    public function chonVoucher(Request $request)
    {
        $code = $request->input('selectedVoucherCode');
        $lichChieuId = $request->input('lichChieuId');
        $lockedSeatIds = $request->input('lockedSeatIds');

        if (empty($code) || $code === 'NONE') {
            session()->forget('APPLIED_VOUCHER_CODE');
            return redirect()->route('thanhtoan.index', compact('lichChieuId', 'lockedSeatIds'))
                ->with('info', 'Đã bỏ chọn mã Voucher giảm giá.');
        }

        $voucher = Voucher::where('Code', $code)->where('IsActive', 1)->first();
        if ($voucher) {
            session(['APPLIED_VOUCHER_CODE' => $voucher->Code]);
            return redirect()->route('thanhtoan.index', compact('lichChieuId', 'lockedSeatIds'))
                ->with('success', "Đã áp dụng mã giảm giá {$voucher->Code} (-" . number_format($voucher->DiscountAmount, 0, ',', '.') . " VNĐ)!");
        }

        return redirect()->route('thanhtoan.index', compact('lichChieuId', 'lockedSeatIds'))
            ->with('error', 'Mã Voucher không hợp lệ hoặc đã hết hạn!');
    }

    public function cancelTransaction(Request $request)
    {
        $lichChieuId = $request->input('lichChieuId');
        $lockedSeatIdsStr = $request->input('lockedSeatIds', '');

        if (!empty($lockedSeatIdsStr)) {
            $seatIds = array_filter(array_map('intval', explode(',', $lockedSeatIdsStr)));
            KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
                ->whereIn('GheID', $seatIds)
                ->delete();
        }

        session()->forget('APPLIED_VOUCHER_CODE');

        $lich = LichChieu::find($lichChieuId);
        $phimId = $lich ? $lich->PhimID : 1;

        return redirect()->route('datve.chonsuat', ['idPhim' => $phimId])
            ->with('info', 'Đã hủy phiên chọn ghế. Bạn có thể chọn lại suất chiếu.');
    }

    public function sendOtp(Request $request)
    {
        $userSession = session('USER_SESSION');
        if (!$userSession) {
            return response()->json(['success' => false, 'message' => 'Vui lòng đăng nhập!']);
        }

        $khachHang = KhachHang::where('UserID', $userSession['UserID'])->first();
        $email = $khachHang ? $khachHang->Email : null;

        // Tạo mã OTP 6 số ngẫu nhiên
        $otp = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        session([
            'PAYMENT_OTP' => $otp,
            'PAYMENT_OTP_EXPIRE' => now()->addSeconds(120)
        ]);

        $msg = "Mã OTP xác thực thanh toán của bạn là: {$otp} (Có hiệu lực trong 120 giây).";

        // Thử gửi qua Email nếu cấu hình SMTP
        $sentEmail = false;
        if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::raw($msg, function ($m) use ($email) {
                    $m->to($email)->subject('[MOVANA Cinema] Mã xác thực OTP đặt vé xem phim');
                });
                $sentEmail = true;
            } catch (\Throwable $e) {
                // Email sending failed, fallback to demo mode display
                $sentEmail = false;
            }
        }

        NhatKyHoatDong::ghiLog('OTP_REQUEST', "Yêu cầu OTP cho {$userSession['UserName']} (Email: {$email})", 'SUCCESS', 'ThanhToan', 'sendOtp');

        if ($sentEmail) {
            return response()->json([
                'success' => true,
                'email' => $email,
                'otp' => null,
                'message' => "Mã OTP 6 số đã được gửi tới email: {$email}. Vui lòng kiểm tra hộp thư!"
            ]);
        } else {
            return response()->json([
                'success' => true,
                'email' => $email,
                'otp' => $otp,
                'message' => "[Chế độ Demo] Đã tạo mã OTP xác thực: {$otp} (Hiệu lực 120s)."
            ]);
        }
    }

    public function processPayment(Request $request)
    {
        if (!session()->has('USER_SESSION')) {
            return redirect()->route('login.index')->with('error', 'Vui lòng đăng nhập!');
        }

        $userSession = session('USER_SESSION');
        $khachHang = KhachHang::where('UserID', $userSession['UserID'])->first();
        if (!$khachHang) {
            return view('thanhtoan.paymenterror', ['error' => 'Không tìm thấy hồ sơ khách hàng.']);
        }

        $lichChieuId = $request->input('lichChieuId');
        $lockedSeatIdsStr = $request->input('lockedSeatIds', '');
        $paymentMethod = $request->input('paymentMethod', 'ATM / Internet Banking');
        $otpInput = trim($request->input('otpCode', ''));
        $dungDiem = $request->input('dungDiem') === '1';

        // Xác thực OTP
        $savedOtp = session('PAYMENT_OTP');
        $otpExpire = session('PAYMENT_OTP_EXPIRE');

        if (empty($savedOtp) || empty($otpInput) || $savedOtp !== $otpInput || now()->greaterThan($otpExpire)) {
            return view('thanhtoan.paymenterror', [
                'error' => 'Mã OTP không chính xác hoặc đã hết hạn (120s). Vui lòng bấm LẤY MÃ OTP để nhận mã mới!'
            ]);
        }

        $seatIds = array_filter(array_map('intval', explode(',', $lockedSeatIdsStr)));
        if (empty($seatIds)) {
            return view('thanhtoan.paymenterror', ['error' => 'Danh sách ghế không hợp lệ.']);
        }

        // Lấy thông tin ghế và giá
        $seats = GheNgoi::whereIn('GheID', $seatIds)->get();
        $prices = TienVe::pluck('GiaTien', 'LoaiGhe')->toArray();

        $tongTienGoc = 0;
        foreach ($seats as $s) {
            $tongTienGoc += ($prices[$s->LoaiGhe] ?? 95000);
        }

        // Giảm giá từ Voucher
        $voucherDiscount = 0;
        $appliedCode = session('APPLIED_VOUCHER_CODE');
        if (!empty($appliedCode)) {
            $voucher = Voucher::where('Code', $appliedCode)->where('IsActive', 1)->first();
            if ($voucher) {
                $voucherDiscount = $voucher->DiscountAmount;
            }
        }

        // Giảm giá từ điểm thành viên (1 điểm = 1.000 VNĐ, tối thiểu 20 điểm)
        $diemHienCo = $khachHang->DiemThanhVien;
        $diemTru = 0;
        $diemGiamTien = 0;

        if ($dungDiem && $diemHienCo >= 20) {
            $tienCoTheGiam = $diemHienCo * 1000;
            $soTienSauVoucher = max(0, $tongTienGoc - $voucherDiscount);
            if ($tienCoTheGiam >= $soTienSauVoucher) {
                $diemGiamTien = $soTienSauVoucher;
                $diemTru = (int)ceil($soTienSauVoucher / 1000);
            } else {
                $diemGiamTien = $tienCoTheGiam;
                $diemTru = $diemHienCo;
            }
        }

        $tongTienPhaiTra = max(0, $tongTienGoc - $voucherDiscount - $diemGiamTien);

        // Tính điểm tích lũy mới
        $diemCong = 0;
        foreach ($seats as $s) {
            $loai = strtolower($s->LoaiGhe);
            if (str_contains($loai, 'vip')) {
                $diemCong += 2;
            } elseif (str_contains($loai, 'doi')) {
                $diemCong += 3;
            } else {
                $diemCong += 1;
            }
        }

        // OTP chỉ dùng 1 lần
        session()->forget(['PAYMENT_OTP', 'PAYMENT_OTP_EXPIRE']);

        $amount = (int) round($tongTienPhaiTra);
        $txnRef = 'MOVANA' . now()->format('YmdHis') . random_int(100, 999);

        // Thông tin đơn chờ thanh toán (chỉ ghi DB sau khi cổng thanh toán xác nhận)
        $pending = [
            'txnRef'        => $txnRef,
            'khachHangId'   => $khachHang->KhachHangID,
            'lichChieuId'   => (int) $lichChieuId,
            'seatIds'       => array_values($seatIds),
            'lockedSeatIds' => $lockedSeatIdsStr,
            'amount'        => $amount,
            'diemTru'       => $diemTru,
            'diemCong'      => $diemCong,
            'paymentMethod' => $paymentMethod,
        ];

        // Điểm thành viên đã trả toàn bộ -> không cần qua cổng thanh toán
        if ($amount <= 0) {
            return $this->finalizeOrder($pending, 'Thanh toán 100% bằng điểm thành viên');
        }

        $retryUrl = route('thanhtoan.index', ['lichChieuId' => $lichChieuId, 'lockedSeatIds' => $lockedSeatIdsStr]);
        $gateway = $paymentMethod === 'Ví Điện Tử MoMo' ? 'momo' : 'vnpay';

        try {
            if ($gateway === 'momo') {
                $momo = app(MoMoService::class);
                if (!$momo->isConfigured()) {
                    return view('thanhtoan.paymenterror', ['error' => 'Cổng MoMo chưa được cấu hình (MOMO_PARTNER_CODE / ACCESS_KEY / SECRET_KEY trong .env).', 'retryUrl' => $retryUrl]);
                }
                if ($amount < 1000 || $amount > 50000000) {
                    return view('thanhtoan.paymenterror', ['error' => 'MoMo chỉ hỗ trợ giao dịch từ 1.000đ đến 50.000.000đ.', 'retryUrl' => $retryUrl]);
                }

                $res = $momo->createPayment($txnRef, $amount, "Thanh toan ve xem phim MOVANA - {$txnRef}");
                if ((int)($res['resultCode'] ?? -1) !== 0 || empty($res['payUrl'])) {
                    NhatKyHoatDong::ghiLog('MOMO_CREATE_FAILED', "Tạo giao dịch MoMo {$txnRef} thất bại: " . ($res['message'] ?? 'N/A'), 'FAILED', 'ThanhToan', 'processPayment');
                    return view('thanhtoan.paymenterror', ['error' => 'MoMo từ chối tạo giao dịch: ' . ($res['message'] ?? 'Không rõ nguyên nhân'), 'retryUrl' => $retryUrl]);
                }
                $redirectUrl = $res['payUrl'];
            } else {
                $vnpay = app(VnPayService::class);
                if (!$vnpay->isConfigured()) {
                    return view('thanhtoan.paymenterror', ['error' => 'Cổng VNPay chưa được cấu hình. Vui lòng điền VNPAY_TMN_CODE và VNPAY_HASH_SECRET trong file .env.', 'retryUrl' => $retryUrl]);
                }
                if ($amount < 5000) {
                    return view('thanhtoan.paymenterror', ['error' => 'VNPay yêu cầu số tiền thanh toán tối thiểu 5.000đ. Vui lòng bỏ chọn dùng điểm hoặc chọn phương thức khác.', 'retryUrl' => $retryUrl]);
                }

                // Thẻ quốc tế -> mở thẳng form thẻ Visa/Master; ATM -> để khách chọn (QR / ATM / Thẻ)
                $bankCode = $paymentMethod === 'Thẻ Quốc Tế Visa / Mastercard' ? 'INTCARD' : null;
                $ip = $request->ip() === '::1' ? '127.0.0.1' : $request->ip();

                $redirectUrl = $vnpay->createPaymentUrl($txnRef, $amount, "Thanh toan ve xem phim MOVANA ma GD {$txnRef}", $ip, $bankCode);
            }
        } catch (\Throwable $e) {
            NhatKyHoatDong::ghiLog('PAYMENT_GATEWAY_ERROR', "Lỗi kết nối cổng thanh toán: {$e->getMessage()}", 'FAILED', 'ThanhToan', 'processPayment');
            return view('thanhtoan.paymenterror', ['error' => 'Không thể kết nối tới cổng thanh toán: ' . $e->getMessage(), 'retryUrl' => $retryUrl]);
        }

        // Gia hạn khóa ghế 15 phút trong lúc khách thanh toán trên cổng
        KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
            ->whereIn('GheID', $seatIds)
            ->update(['ThoiGianHetHan' => now()->addMinutes(15)]);

        session(['PENDING_PAYMENT' => $pending]);

        NhatKyHoatDong::ghiLog(
            'PAYMENT_REDIRECT',
            "Chuyển hướng giao dịch {$txnRef} sang " . strtoupper($gateway) . ' (' . number_format($amount, 0, ',', '.') . ' VNĐ)',
            'SUCCESS',
            'ThanhToan',
            'processPayment'
        );

        return redirect()->away($redirectUrl);
    }

    /**
     * VNPay redirect khách về sau khi thanh toán (vnp_ReturnUrl).
     */
    public function vnpayReturn(Request $request, VnPayService $vnpay)
    {
        $params = $this->rawQueryParams($request);

        if (!$vnpay->verifySignature($params)) {
            NhatKyHoatDong::ghiLog('VNPAY_INVALID_SIGNATURE', 'Chữ ký VNPay không hợp lệ: ' . ($params['vnp_TxnRef'] ?? ''), 'FAILED', 'ThanhToan', 'vnpayReturn');
            return view('thanhtoan.paymenterror', ['error' => 'Chữ ký dữ liệu từ VNPay không hợp lệ. Giao dịch bị từ chối.']);
        }

        $txnRef = $params['vnp_TxnRef'] ?? '';
        if ($orderId = $this->completedOrderId($txnRef)) {
            return redirect()->route('thanhtoan.success', ['orderId' => $orderId]);
        }

        $pending = session('PENDING_PAYMENT');
        if (!$pending || $pending['txnRef'] !== $txnRef) {
            return view('thanhtoan.paymenterror', ['error' => 'Không tìm thấy phiên thanh toán tương ứng (có thể đã hết hạn).']);
        }

        $retryUrl = route('thanhtoan.index', ['lichChieuId' => $pending['lichChieuId'], 'lockedSeatIds' => $pending['lockedSeatIds']]);
        $responseCode = $params['vnp_ResponseCode'] ?? '';
        $transStatus = $params['vnp_TransactionStatus'] ?? '';

        if ($responseCode !== '00' || $transStatus !== '00') {
            session()->forget('PENDING_PAYMENT');
            NhatKyHoatDong::ghiLog('VNPAY_FAILED', "Giao dịch VNPay {$txnRef} thất bại (mã {$responseCode})", 'FAILED', 'ThanhToan', 'vnpayReturn');
            return view('thanhtoan.paymenterror', ['error' => 'VNPay: ' . VnPayService::message($responseCode), 'retryUrl' => $retryUrl]);
        }

        if ((int)($params['vnp_Amount'] ?? 0) !== $pending['amount'] * 100) {
            NhatKyHoatDong::ghiLog('VNPAY_AMOUNT_MISMATCH', "Sai lệch số tiền giao dịch {$txnRef}", 'FAILED', 'ThanhToan', 'vnpayReturn');
            return view('thanhtoan.paymenterror', ['error' => 'Số tiền thanh toán không khớp với đơn hàng.']);
        }

        $note = 'VNPay - Mã GD: ' . ($params['vnp_TransactionNo'] ?? '') . ', NH: ' . ($params['vnp_BankCode'] ?? '') . ', Loại thẻ: ' . ($params['vnp_CardType'] ?? '');
        return $this->finalizeOrder($pending, $note);
    }

    /**
     * MoMo redirect khách về sau khi thanh toán (redirectUrl).
     */
    public function momoReturn(Request $request, MoMoService $momo)
    {
        $params = $this->rawQueryParams($request);

        if (!$momo->verifySignature($params)) {
            NhatKyHoatDong::ghiLog('MOMO_INVALID_SIGNATURE', 'Chữ ký MoMo không hợp lệ: ' . ($params['orderId'] ?? ''), 'FAILED', 'ThanhToan', 'momoReturn');
            return view('thanhtoan.paymenterror', ['error' => 'Chữ ký dữ liệu từ MoMo không hợp lệ. Giao dịch bị từ chối.']);
        }

        $txnRef = $params['orderId'] ?? '';
        if ($orderId = $this->completedOrderId($txnRef)) {
            return redirect()->route('thanhtoan.success', ['orderId' => $orderId]);
        }

        $pending = session('PENDING_PAYMENT');
        if (!$pending || $pending['txnRef'] !== $txnRef) {
            return view('thanhtoan.paymenterror', ['error' => 'Không tìm thấy phiên thanh toán tương ứng (có thể đã hết hạn).']);
        }

        $retryUrl = route('thanhtoan.index', ['lichChieuId' => $pending['lichChieuId'], 'lockedSeatIds' => $pending['lockedSeatIds']]);

        if ((string)($params['resultCode'] ?? '') !== '0') {
            session()->forget('PENDING_PAYMENT');
            NhatKyHoatDong::ghiLog('MOMO_FAILED', "Giao dịch MoMo {$txnRef} thất bại (mã {$params['resultCode']})", 'FAILED', 'ThanhToan', 'momoReturn');
            return view('thanhtoan.paymenterror', ['error' => 'MoMo: ' . ($params['message'] ?? 'Giao dịch không thành công.'), 'retryUrl' => $retryUrl]);
        }

        if ((int)($params['amount'] ?? 0) !== $pending['amount']) {
            NhatKyHoatDong::ghiLog('MOMO_AMOUNT_MISMATCH', "Sai lệch số tiền giao dịch {$txnRef}", 'FAILED', 'ThanhToan', 'momoReturn');
            return view('thanhtoan.paymenterror', ['error' => 'Số tiền thanh toán không khớp với đơn hàng.']);
        }

        $note = 'MoMo - Mã GD: ' . ($params['transId'] ?? '') . ', Hình thức: ' . ($params['payType'] ?? '');
        return $this->finalizeOrder($pending, $note);
    }

    /**
     * Ghi đơn đặt vé vào DB sau khi thanh toán đã được xác nhận.
     */
    private function finalizeOrder(array $pending, string $gatewayNote)
    {
        $lichChieuId = $pending['lichChieuId'];
        $seatIds = $pending['seatIds'];

        // Chặn trường hợp ghế đã bị bán trong lúc khách đang ở cổng thanh toán
        $daBan = ChiTietVe::where('LichChieuID', $lichChieuId)
            ->whereIn('GheID', $seatIds)
            ->whereHas('donDatVe', fn($q) => $q->where('TrangThaiDonHang', 'Đã thanh toán'))
            ->exists();
        if ($daBan) {
            session()->forget('PENDING_PAYMENT');
            NhatKyHoatDong::ghiLog('PAYMENT_SEAT_CONFLICT', "Ghế đã bị đặt trước khi hoàn tất giao dịch {$pending['txnRef']} ({$gatewayNote})", 'FAILED', 'ThanhToan', 'finalizeOrder');
            return view('thanhtoan.paymenterror', [
                'error' => "Rất tiếc, ghế bạn chọn đã được người khác đặt trong lúc thanh toán. Giao dịch {$pending['txnRef']} sẽ được hoàn tiền."
            ]);
        }

        $khachHang = KhachHang::find($pending['khachHangId']);
        $seats = GheNgoi::whereIn('GheID', $seatIds)->get();

        DB::beginTransaction();
        try {
            // 1. Tạo đơn đặt vé
            $donHang = DonDatVe::create([
                'KhachHangID' => $pending['khachHangId'],
                'TongTienDonHang' => $pending['amount'],
                'TrangThaiDonHang' => 'Đã thanh toán',
                'ThoiGianDat' => now()
            ]);

            // 2. Tạo chi tiết vé
            foreach ($seats as $s) {
                ChiTietVe::create([
                    'DonDatVeID' => $donHang->DonDatVeID,
                    'LichChieuID' => $lichChieuId,
                    'GheID' => $s->GheID,
                    'LoaiGhe' => $s->LoaiGhe,
                    'LoaiVe' => 'Nguoi Lon',
                    'TrangThaiSuDung' => 0
                ]);
            }

            // 3. Cập nhật điểm thành viên
            if ($khachHang) {
                $khachHang->DiemThanhVien = max(0, $khachHang->DiemThanhVien - $pending['diemTru']) + $pending['diemCong'];
                $khachHang->save();
            }

            // 4. Xóa khóa ghế tạm thời
            KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
                ->whereIn('GheID', $seatIds)
                ->delete();

            DB::commit();

            // 5. Dọn session & đánh dấu giao dịch đã hoàn tất (tránh tạo trùng khi F5)
            session()->forget(['PENDING_PAYMENT', 'APPLIED_VOUCHER_CODE']);
            $completed = session('COMPLETED_PAYMENTS', []);
            $completed[$pending['txnRef']] = $donHang->DonDatVeID;
            session(['COMPLETED_PAYMENTS' => $completed]);

            NhatKyHoatDong::ghiLog(
                'PAYMENT_SUCCESS',
                "Thanh toán thành công đơn vé #{$donHang->DonDatVeID} - GD {$pending['txnRef']} (" . number_format($pending['amount'], 0, ',', '.') . " VNĐ - {$pending['paymentMethod']} | {$gatewayNote})",
                'SUCCESS',
                'ThanhToan',
                'finalizeOrder'
            );

            return redirect()->route('thanhtoan.success', ['orderId' => $donHang->DonDatVeID]);
        } catch (\Throwable $e) {
            DB::rollBack();

            NhatKyHoatDong::ghiLog('PAYMENT_FAILED', "Lỗi thanh toán: {$e->getMessage()}", 'FAILED', 'ThanhToan', 'finalizeOrder');

            return view('thanhtoan.paymenterror', ['error' => 'Lỗi xử lý giao dịch: ' . $e->getMessage()]);
        }
    }

    private function completedOrderId(string $txnRef): ?int
    {
        return session('COMPLETED_PAYMENTS', [])[$txnRef] ?? null;
    }

    /**
     * Lấy query string gốc (không qua middleware TrimStrings / ConvertEmptyStringsToNull)
     * để tính chữ ký chính xác.
     */
    private function rawQueryParams(Request $request): array
    {
        parse_str((string) $request->server('QUERY_STRING', ''), $params);
        return $params;
    }

    public function paymentSuccess($orderId)
    {
        $donHang = DonDatVe::with([
            'khachHang',
            'chiTietVes.lichChieu.phim',
            'chiTietVes.lichChieu.phongChieu.rapChieu',
            'chiTietVes.gheNgoi'
        ])->findOrFail($orderId);

        return view('thanhtoan.paymentsuccess', compact('donHang'));
    }

    public function checkIn($chiTietVeId)
    {
        $ve = ChiTietVe::with(['donDatVe', 'lichChieu.phim', 'gheNgoi'])->findOrFail($chiTietVeId);

        $ve->TrangThaiSuDung = 1;
        $ve->save();

        NhatKyHoatDong::ghiLog('CHECK_IN_TICKET', "Check-in vé #{$chiTietVeId} tại rạp", 'SUCCESS', 'ThanhToan', 'checkIn');

        return back()->with('success', "Check-in thành công cho vé #{$chiTietVeId} (Ghế: {$ve->gheNgoi->MaGhe})!");
    }
}
