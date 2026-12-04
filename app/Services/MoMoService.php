<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * Tích hợp cổng thanh toán Ví MoMo (API v2 - môi trường Test).
 * Tài liệu: https://developers.momo.vn/v3/docs/payment/api/wallet/onetime
 */
class MoMoService
{
    public function isConfigured(): bool
    {
        return !empty(config('services.momo.partner_code'))
            && !empty(config('services.momo.access_key'))
            && !empty(config('services.momo.secret_key'));
    }

    /**
     * Gọi API MoMo để tạo giao dịch, trả về mảng JSON (có payUrl nếu thành công).
     */
    public function createPayment(string $orderId, int $amount, string $orderInfo, string $extraData = ''): array
    {
        $cfg = config('services.momo');

        $partnerCode = $cfg['partner_code'];
        $accessKey   = $cfg['access_key'];
        $requestId   = $orderId . '_' . time();
        $redirectUrl = $cfg['return_url'] ?: route('thanhtoan.momo.return');
        $ipnUrl      = $cfg['ipn_url'] ?: $redirectUrl;
        $requestType = $cfg['request_type'] ?: 'captureWallet';

        // Chuỗi ký theo đúng thứ tự alphabet MoMo quy định
        $rawHash = "accessKey={$accessKey}&amount={$amount}&extraData={$extraData}&ipnUrl={$ipnUrl}"
            . "&orderId={$orderId}&orderInfo={$orderInfo}&partnerCode={$partnerCode}"
            . "&redirectUrl={$redirectUrl}&requestId={$requestId}&requestType={$requestType}";

        $payload = [
            'partnerCode' => $partnerCode,
            'partnerName' => 'MOVANA Cinema',
            'storeId'     => 'MOVANA',
            'requestId'   => $requestId,
            'amount'      => $amount,
            'orderId'     => $orderId,
            'orderInfo'   => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl'      => $ipnUrl,
            'lang'        => 'vi',
            'extraData'   => $extraData,
            'requestType' => $requestType,
            'signature'   => hash_hmac('sha256', $rawHash, $cfg['secret_key']),
        ];

        $response = Http::withOptions(['verify' => (bool)config('services.payment_verify_ssl')])
            ->timeout(30)
            ->acceptJson()
            ->post($cfg['endpoint'], $payload);

        return $response->json() ?? ['resultCode' => -1, 'message' => 'Không nhận được phản hồi từ MoMo (HTTP ' . $response->status() . ').'];
    }

    /**
     * Xác minh chữ ký dữ liệu MoMo trả về qua redirectUrl / ipnUrl.
     */
    public function verifySignature(array $p): bool
    {
        $received = (string)($p['signature'] ?? '');
        if ($received === '') {
            return false;
        }

        $g = fn($k) => (string)($p[$k] ?? '');

        $rawHash = 'accessKey=' . config('services.momo.access_key')
            . '&amount=' . $g('amount')
            . '&extraData=' . $g('extraData')
            . '&message=' . $g('message')
            . '&orderId=' . $g('orderId')
            . '&orderInfo=' . $g('orderInfo')
            . '&orderType=' . $g('orderType')
            . '&partnerCode=' . $g('partnerCode')
            . '&payType=' . $g('payType')
            . '&requestId=' . $g('requestId')
            . '&responseTime=' . $g('responseTime')
            . '&resultCode=' . $g('resultCode')
            . '&transId=' . $g('transId');

        $calculated = hash_hmac('sha256', $rawHash, config('services.momo.secret_key'));

        return hash_equals($calculated, $received);
    }
}
