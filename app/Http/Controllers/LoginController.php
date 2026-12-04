<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use App\Models\NguoiDung;
use App\Models\KhachHang;
use App\Models\NhatKyHoatDong;

class LoginController extends Controller
{
    public function index()
    {
        $savedUsername = request()->cookie('username', '');
        $savedPassword = request()->cookie('password', '');

        return view('login.index_dangnhap', compact('savedUsername', 'savedPassword'));
    }

    public function login(Request $request)
    {
        $username = trim($request->input('username', ''));
        $password = trim($request->input('password', ''));
        $ghinho = $request->input('ghinho');

        $user = NguoiDung::with('nhom')
            ->where('UserName', $username)
            ->where('Password', $password)
            ->first();

        if ($user) {
            $khachHang = KhachHang::where('UserID', $user->UserID)->first();
            $fullName = $khachHang ? $khachHang->TenDayDu : $user->Name;

            $roleName = $user->nhom ? $user->nhom->Name : 'Customer';

            $userSession = [
                'UserID' => $user->UserID,
                'UserName' => $user->UserName,
                'FullName' => $fullName,
                'GroupID' => (string)$user->GroupID,
                'RoleName' => $roleName
            ];

            session([
                'USER_SESSION' => $userSession,
                'SESSION_GROUP' => [$roleName]
            ]);

            NhatKyHoatDong::ghiLog('LOGIN', "Đăng nhập thành công: {$username}", 'SUCCESS', 'Login', 'login');

            if ($ghinho === 'on') {
                Cookie::queue('username', $username, 1440);
                Cookie::queue('password', $password, 1440);
            }

            if ($user->GroupID == 1) {
                return redirect()->route('admin.quanly')->with('success', "Chào mừng Quản trị viên {$fullName}!");
            } elseif ($user->GroupID == 3) {
                return redirect()->route('hotro.index')->with('success', "Chào mừng Nhân viên {$fullName}!");
            } else {
                return redirect()->route('home.phimdangchieu')->with('success', "Đăng nhập thành công! Chào bạn {$fullName}.");
            }
        }

        NhatKyHoatDong::ghiLog('LOGIN', "Đăng nhập thất bại: sai tài khoản hoặc mật khẩu ({$username})", 'FAILED', 'Login', 'login');

        return back()->withInput()->with('error', 'Bạn đã nhập sai tài khoản hoặc mật khẩu!');
    }

    public function signOut()
    {
        $user = session('USER_SESSION');
        if ($user) {
            NhatKyHoatDong::ghiLog('LOGOUT', "Người dùng đăng xuất: {$user['UserName']}", 'SUCCESS', 'Login', 'signOut');
        }

        session()->forget(['USER_SESSION', 'SESSION_GROUP', 'APPLIED_VOUCHER_CODE']);
        session()->flush();

        Cookie::queue(Cookie::forget('username'));
        Cookie::queue(Cookie::forget('password'));

        return redirect()->route('home.phimdangchieu')->with('success', 'Bạn đã đăng xuất thành công.');
    }
}
