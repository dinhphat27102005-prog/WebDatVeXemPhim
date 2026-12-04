<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NguoiDung;
use App\Models\KhachHang;
use App\Models\DonDatVe;
use App\Models\ChiTietVe;
use App\Models\NhatKyHoatDong;

class HoTroKhachHangController extends Controller
{
    private function checkStaffOrAdmin()
    {
        $user = session('USER_SESSION');
        if (!$user || !in_array($user['GroupID'], ['1', '3'])) {
            abort(403, 'Trang này chỉ dành cho Nhân viên hoặc Quản trị viên!');
        }
    }

    public function index(Request $request)
    {
        $this->checkStaffOrAdmin();

        $searchKeyword = trim($request->input('searchKeyword', ''));
        $pendingOrderId = $request->input('pendingOrderId');

        $query = KhachHang::with('nguoiDung');

        if (!empty($searchKeyword)) {
            $query->where(function ($q) use ($searchKeyword) {
                $q->where('TenDayDu', 'like', "%{$searchKeyword}%")
                  ->orWhere('SoDienThoai', 'like', "%{$searchKeyword}%")
                  ->orWhere('Email', 'like', "%{$searchKeyword}%");
            });
        }

        $customers = $query->orderBy('KhachHangID', 'desc')->get();

        return view('hotrokhachhang.index', compact('customers', 'searchKeyword', 'pendingOrderId'));
    }

    public function xacNhanTichDiem(Request $request)
    {
        $this->checkStaffOrAdmin();

        $orderId = $request->input('orderId');
        $targetKhachId = $request->input('targetKhachId');

        $donHang = DonDatVe::with('chiTietVes')->find($orderId);
        $khach = KhachHang::find($targetKhachId);

        if (!$donHang || !$khach) {
            return back()->with('error', 'Không tìm thấy đơn hàng hoặc khách hàng hợp lệ!');
        }

        $diemCong = 0;
        foreach ($donHang->chiTietVes as $ve) {
            $loai = strtolower($ve->LoaiGhe ?? '');
            if (str_contains($loai, 'vip')) {
                $diemCong += 2;
            } elseif (str_contains($loai, 'doi')) {
                $diemCong += 3;
            } else {
                $diemCong += 1;
            }
        }

        $donHang->KhachHangID = $khach->KhachHangID;
        $donHang->save();

        $khach->DiemThanhVien = ($khach->DiemThanhVien ?: 0) + $diemCong;
        $khach->save();

        NhatKyHoatDong::ghiLog('MANUAL_LOYALTY_POINTS', "Nhân viên tích {$diemCong} điểm cho khách: {$khach->TenDayDu} (Đơn #{$orderId})", 'SUCCESS', 'HoTroKhachHang', 'xacNhanTichDiem');

        return redirect()->route('hotro.index')
            ->with('success', "Đã tích thành công {$diemCong} điểm cho khách hàng: {$khach->TenDayDu}!");
    }
}
