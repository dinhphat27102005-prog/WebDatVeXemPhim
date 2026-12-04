<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NguoiDung;
use App\Models\KhachHang;
use App\Models\NhatKyHoatDong;

class RegisterController extends Controller
{
    public function index()
    {
        return view('register.index_dangky');
    }

    public function dangKy(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:nguoidung,UserName',
            'password' => 'required|string|min:4|max:100',
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:khach_hang,Email',
            'phone' => 'required|string|max:20',
            'ngaysinh' => 'nullable|date'
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập!',
            'username.unique' => 'Tên đăng nhập này đã có người sử dụng!',
            'password.required' => 'Vui lòng nhập mật khẩu!',
            'password.min' => 'Mật khẩu phải từ 4 ký tự trở lên!',
            'name.required' => 'Vui lòng nhập họ và tên!',
            'email.required' => 'Vui lòng nhập địa chỉ email!',
            'email.email' => 'Địa chỉ email không đúng định dạng!',
            'email.unique' => 'Email này đã được đăng ký tài khoản khác!',
            'phone.required' => 'Vui lòng nhập số điện thoại!'
        ]);

        try {
            $user = NguoiDung::create([
                'UserName' => trim($request->input('username')),
                'Password' => trim($request->input('password')),
                'GroupID' => 2, // Customer
                'Name' => trim($request->input('name'))
            ]);

            $khach = KhachHang::create([
                'UserID' => $user->UserID,
                'TenDayDu' => trim($request->input('name')),
                'Email' => trim($request->input('email')),
                'SoDienThoai' => trim($request->input('phone')),
                'Ngaysinh' => $request->input('ngaysinh') ?: null,
                'DiemThanhVien' => 0,
                'NgayTaoTaiKhoan' => now()
            ]);

            NhatKyHoatDong::ghiLog('REGISTER', "Đăng ký tài khoản thành công: {$user->UserName}", 'SUCCESS', 'Register', 'dangKy');

            return redirect()->route('login.index')->with('success', 'Đăng ký tài khoản thành công! Mời bạn đăng nhập.');
        } catch (\Throwable $e) {
            NhatKyHoatDong::ghiLog('REGISTER', "Đăng ký thất bại: {$e->getMessage()}", 'FAILED', 'Register', 'dangKy');
            return back()->withInput()->with('error', 'Có lỗi xảy ra trong quá trình đăng ký: ' . $e->getMessage());
        }
    }
}
