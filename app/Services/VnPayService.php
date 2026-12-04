<?php

namespace App\Services;

use Carbon\Carbon;

/**
 * Tích hợp cổng thanh toán VNPay (API v2.1.0 - Sandbox).
 * Tài liệu: https://sandbox.vnpayment.vn/apis/docs/thanh-toan-pay/pay.html
 */
class VnPayService
{
    /** Bảng mã phản hồi vnp_ResponseCode thường gặp */
    public const RESPONSE_MESSAGES = [
        '00' => 'Giao dịch thành công.',
        '07' => 'Trừ tiền thành công nhưng giao dịch bị nghi ngờ gian lận.',
        '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ Internet Banking.',
        '10' => 'Xác thực thông tin thẻ/tài khoản không đúng quá 3 lần.',
        '11' => 'Đã hết hạn chờ thanh toán.',
        '12' => 'Thẻ/Tài khoản bị khóa.',
        '13' => 'Nhập sai mật khẩu xác thực giao dịch (OTP).',
        '24' => 'Khách hàng đã hủy giao dịch.',
        '51' => 'Tài khoản không đủ số dư.',
        '65' => 'Tài khoản đã vượt quá hạn mức giao dịch trong ngày.',
        '75' => 'Ngân hàng thanh toán đang bảo trì.',
        '79' => 'Nhập sai mật khẩu thanh toán quá số lần quy định.',
        '99' => 'Lỗi không xác định.',
    ];

    public function isConfigured(): bool
    {
        return !empty(config('services.vnpay.tmn_code')) && !empty(config('services.vnpay.hash_secret'));
    }

    /**
     * Tạo URL chuyển hướng sang trang thanh toán VNPay.
     *
     * @param string      $txnRef    Mã giao dịch duy nhất của hệ thống
     * @param int         $amount    Số tiền (VNĐ)
     * @param string      $orderInfo Nội dung thanh toán (không dấu)
     * @param string      $ipAddr    IP khách hàng
     * @param string|null $bankCode  VNPAYQR | VNBANK | INTCARD | null (để khách tự chọn)
     */
    public function createPaymentUrl(string $txnRef, int $amount, string $orderInfo, string $ipAddr, ?string $bankCode = null): string
    {
        $now = Carbon::now('Asia/Ho_Chi_Minh');

        $params = [
            'vnp_Version'    => '2.1.0',
            'vnp_Command'    => 'pay',
            'vnp_TmnCode'    => config('services.vnpay.tmn_code'),
            'vnp_Amount'     => $amount * 100, // VNPay yêu cầu nhân 100
            'vnp_CurrCode'   => 'VND',
            'vnp_TxnRef'     => $txnRef,
            'vnp_OrderInfo'  => $orderInfo,
            'vnp_OrderType'  => 'other',
            'vnp_Locale'     => 'vn',
            'vnp_ReturnUrl'  => config('services.vnpay.return_url') ?: route('thanhtoan.vnpay.return'),
            'vnp_IpAddr'     => $ipAddr,
            'vnp_CreateDate' => $now->format('YmdHis'),
            'vnp_ExpireDate' => $now->copy()->addMinutes(15)->format('YmdHis'),
        ];

        if (!empty($bankCode)) {
            $params['vnp_BankCode'] = $bankCode;
        }

        $query = $this->buildQuery($params);
        $secureHash = hash_hmac('sha512', $query, config('services.vnpay.hash_secret'));

        return config('services.vnpay.url') . '?' . $query . '&vnp_SecureHash=' . $secureHash;
    }

    /**
     * Xác minh chữ ký dữ liệu VNPay trả về (Return URL / IPN).
     */
    public function verifySignature(array $params): bool
    {
        $receivedHash = (string)($params['vnp_SecureHash'] ?? '');
        if ($receivedHash === '') {
            return false;
        }

        $data = array_filter(
            $params,
            fn($key) => str_starts_with($key, 'vnp_') && !in_array($key, ['vnp_SecureHash', 'vnp_SecureHashType'], true),
            ARRAY_FILTER_USE_KEY
        );

        $calculated = hash_hmac('sha512', $this->buildQuery($data), config('services.vnpay.hash_secret'));

        return hash_equals(strtolower($calculated), strtolower($receivedHash));
    }

    public static function message(string $code): string
    {
        return self::RESPONSE_MESSAGES[$code] ?? "Giao dịch thất bại (mã lỗi {$code}).";
    }

    /** Sắp xếp tham số theo key và urlencode đúng chuẩn VNPay */
    private function buildQuery(array $params): string
    {
        ksort($params);
        $parts = [];
        foreach ($params as $key => $value) {
            $parts[] = urlencode($key) . '=' . urlencode((string)$value);
        }
        return implode('&', $parts);
    }
}
