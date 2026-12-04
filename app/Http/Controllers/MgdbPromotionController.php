<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Voucher;

class MgdbPromotionController extends Controller
{
    public function index()
    {
        $vouchers = Voucher::where('IsActive', 1)->get();
        return view('promotion.index', compact('vouchers'));
    }

    public function claimVoucher(Request $request)
    {
        $code = $request->input('code');
        $voucher = Voucher::where('Code', $code)->where('IsActive', 1)->first();

        if ($voucher) {
            session(['APPLIED_VOUCHER_CODE' => $voucher->Code]);
            return redirect()->route('promotion.index')
                ->with('success', "Bạn đã nhận thành công Voucher {$voucher->Code} (-" . number_format($voucher->DiscountAmount, 0, ',', '.') . " VNĐ)! Mã sẽ tự động áp dụng khi thanh toán vé.");
        }

        return redirect()->route('promotion.index')->with('error', 'Voucher không tồn tại hoặc đã hết hạn.');
    }
}
