<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NguoiDung;
use App\Models\NhomNguoiDung;
use App\Models\KhachHang;
use App\Models\NhatKyHoatDong;

class QuanLyNguoiDungController extends Controller
{
    private function checkAdmin()
    {
        $user = session('USER_SESSION');
        if (!$user || $user['GroupID'] != '1') {
            abort(403, 'Bạn không có quyền truy cập trang Quản lý Người dùng!');
        }
    }

    public function index(Request $request)
    {
        $this->checkAdmin();

        $searchKeyword = trim($request->input('searchKeyword', ''));

        $query = NguoiDung::with(['nhom', 'khachHang']);

        if (!empty($searchKeyword)) {
            $query->where(function ($q) use ($searchKeyword) {
                $q->where('Name', 'like', "%{$searchKeyword}%")
                  ->orWhere('UserName', 'like', "%{$searchKeyword}%")
                  ->orWhereHas('khachHang', function ($sub) use ($searchKeyword) {
                      $sub->where('SoDienThoai', 'like', "%{$searchKeyword}%")
                          ->orWhere('Email', 'like', "%{$searchKeyword}%");
                  });
            });
        }

        $users = $query->orderBy('UserID')->paginate(10)->withQueryString();

        // Statistics by group
        $stats = NhomNguoiDung::withCount('nguoiDungs')->get();

        return view('quanlynguoidung.quanlynguoidung', compact('users', 'stats', 'searchKeyword'));
    }

    public function thayDoiQuyen($id)
    {
        $this->checkAdmin();

        $user = NguoiDung::findOrFail($id);
        if ($user->UserName === 'admin' || $user->UserID == 1) {
            return back()->with('error', 'Không thể thay đổi quyền của tài khoản Admin gốc!');
        }

        // Toggle between Customer (2) and Staff (3)
        $user->GroupID = ($user->GroupID == 2) ? 3 : 2;
        $user->save();

        $roleName = ($user->GroupID == 3) ? 'Nhân viên (Staff)' : 'Khách hàng (Customer)';
        NhatKyHoatDong::ghiLog('CHANGE_USER_ROLE', "Đổi quyền người dùng {$user->UserName} sang {$roleName}", 'SUCCESS', 'QuanLyNguoiDung', 'thayDoiQuyen');

        return back()->with('success', "Đã cập nhật quyền cho tài khoản {$user->UserName} sang {$roleName}!");
    }

    public function xoaUser($id)
    {
        $this->checkAdmin();

        $user = NguoiDung::findOrFail($id);
        if ($user->UserName === 'admin' || $user->UserID == 1) {
            return back()->with('error', 'Không thể xóa tài khoản Admin gốc!');
        }

        $username = $user->UserName;
        $user->delete();

        NhatKyHoatDong::ghiLog('DELETE_USER', "Xóa tài khoản người dùng: {$username}", 'SUCCESS', 'QuanLyNguoiDung', 'xoaUser');

        return redirect()->route('admin.nguoidung')->with('success', "Đã xóa tài khoản {$username} thành công!");
    }
}
