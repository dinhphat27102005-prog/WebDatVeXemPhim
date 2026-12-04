<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KhachHang;
use App\Models\DonDatVe;

class LichSuGiaoDichController extends Controller
{
    public function lichSuDatVe()
    {
        if (!session()->has('USER_SESSION')) {
            return redirect()->route('login.index')->with('error', 'Vui lòng đăng nhập để xem lịch sử giao dịch!');
        }

        $userSession = session('USER_SESSION');
        $khachHang = KhachHang::where('UserID', $userSession['UserID'])->first();

        if (!$khachHang) {
            return redirect()->route('home.phimdangchieu')->with('error', 'Không tìm thấy thông tin khách hàng!');
        }

        $history = DonDatVe::with([
            'chiTietVes.lichChieu.phim',
            'chiTietVes.lichChieu.phongChieu.rapChieu',
            'chiTietVes.gheNgoi'
        ])
        ->where('KhachHangID', $khachHang->KhachHangID)
        ->orderBy('ThoiGianDat', 'desc')
        ->get();

        return view('lichsugiaodich.lichsudatve', compact('history', 'khachHang'));
    }
}
