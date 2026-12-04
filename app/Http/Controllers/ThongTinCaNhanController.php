<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NguoiDung;
use App\Models\KhachHang;
use App\Models\NhatKyHoatDong;

class ThongTinCaNhanController extends Controller
{
    private function checkLogin()
    {
        if (!session()->has('USER_SESSION')) {
            abort(redirect()->route('login.index')->with('error', 'Vui lòng đăng nhập!'));
        }
    }

    public function index()
    {
        $this->checkLogin();

        $userSession = session('USER_SESSION');
        $user = NguoiDung::findOrFail($userSession['UserID']);
        $khachHang = KhachHang::where('UserID', $user->UserID)->first();

        return view('thongtincanhan.index', compact('user', 'khachHang'));
    }

    public function capNhatThongTin(Request $request)
    {
        $this->checkLogin();

        $userSession = session('USER_SESSION');
        $user = NguoiDung::findOrFail($userSession['UserID']);
        $khachHang = KhachHang::where('UserID', $user->UserID)->first();

        $request->validate([
            'TenDayDu' => 'required|string|max:150',
            'SoDienThoai' => 'required|string|max:20',
            'Ngaysinh' => 'nullable|date'
        ]);

        $user->Name = $request->input('TenDayDu');
        $user->save();

        if ($khachHang) {
            $khachHang->TenDayDu = $request->input('TenDayDu');
            $khachHang->SoDienThoai = $request->input('SoDienThoai');
            $khachHang->Ngaysinh = $request->input('Ngaysinh');
            $khachHang->save();
        }

        // Update session name
        $userSession['FullName'] = $request->input('TenDayDu');
        session(['USER_SESSION' => $userSession]);

        NhatKyHoatDong::ghiLog('UPDATE_PROFILE', "Cập nhật thông tin cá nhân: {$user->UserName}", 'SUCCESS', 'ThongTinCaNhan', 'capNhatThongTin');

        return back()->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }

    public function doiMatKhau()
    {
        $this->checkLogin();
        return view('thongtincanhan.doimatkhau');
    }

    public function doiMatKhauPost(Request $request)
    {
        $this->checkLogin();

        $request->validate([
            'MatKhauCu' => 'required',
            'MatKhauMoi' => 'required|min:4|different:MatKhauCu',
            'XacNhanMatKhau' => 'required|same:MatKhauMoi'
        ], [
            'MatKhauCu.required' => 'Vui lòng nhập mật khẩu cũ!',
            'MatKhauMoi.required' => 'Vui lòng nhập mật khẩu mới!',
            'MatKhauMoi.min' => 'Mật khẩu mới phải từ 4 ký tự trở lên!',
            'MatKhauMoi.different' => 'Mật khẩu mới không được trùng với mật khẩu cũ!',
            'XacNhanMatKhau.required' => 'Vui lòng xác nhận mật khẩu mới!',
            'XacNhanMatKhau.same' => 'Mật khẩu xác nhận không khớp!'
        ]);

        $userSession = session('USER_SESSION');
        $user = NguoiDung::findOrFail($userSession['UserID']);

        if ($user->Password !== $request->input('MatKhauCu')) {
            NhatKyHoatDong::ghiLog('CHANGE_PASSWORD', "Thất bại: sai mật khẩu hiện tại ({$user->UserName})", 'FAILED', 'ThongTinCaNhan', 'doiMatKhauPost');
            return back()->with('error', 'Mật khẩu hiện tại không chính xác!');
        }

        $user->Password = $request->input('MatKhauMoi');
        $user->save();

        NhatKyHoatDong::ghiLog('CHANGE_PASSWORD', "Đổi mật khẩu thành công: {$user->UserName}", 'SUCCESS', 'ThongTinCaNhan', 'doiMatKhauPost');

        return redirect()->route('thongtincanhan.index')->with('success', 'Đổi mật khẩu thành công!');
    }
}
