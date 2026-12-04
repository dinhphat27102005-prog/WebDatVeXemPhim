<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DatVeController;
use App\Http\Controllers\ThanhToanController;
use App\Http\Controllers\ChucNangAdminController;
use App\Http\Controllers\QuanLyNguoiDungController;
use App\Http\Controllers\BaoCaoDoanhThuController;
use App\Http\Controllers\LichSuGiaoDichController;
use App\Http\Controllers\ThongTinCaNhanController;
use App\Http\Controllers\HoTroKhachHangController;
use App\Http\Controllers\MgdbPromotionController;
use App\Http\Controllers\MgdbCustomerFeedbackController;
use App\Http\Controllers\Neo4jController;

/*
|--------------------------------------------------------------------------
| Web Routes - MOVANA Cinema Booking System
|--------------------------------------------------------------------------
*/

// Home & Movies (Public - không cần đăng nhập)
Route::get('/', [HomeController::class, 'landingPage'])->name('home');
Route::get('/Home/LandingPage', [HomeController::class, 'landingPage'])->name('home.landing');
Route::get('/Home/PhimDangChieu', [HomeController::class, 'phimDangChieu'])->name('home.phimdangchieu');
Route::get('/Home/ChiTietPhim/{id}', [HomeController::class, 'chiTietPhim'])->name('home.chitietphim');
Route::get('/Home/PhimTheoTheLoai/{id}', [HomeController::class, 'phimTheoTheLoai'])->name('home.phimtheotheloai');
Route::get('/Home/PhimTheo_Rap/{id}', [HomeController::class, 'phimTheoRap'])->name('home.phimtheorap');
Route::match(['get', 'post'], '/Home/TimKiemPhim', [HomeController::class, 'timKiemPhim'])->name('home.timkiemphim');
Route::get('/Home/GioiThieu', [HomeController::class, 'gioiThieu'])->name('home.gioithieu');
Route::get('/Home/ChinhSachTichDiem', [HomeController::class, 'chinhSachTichDiem'])->name('home.chinhsachtichdiem');
Route::get('/Home/Contact', [HomeController::class, 'contact'])->name('home.contact');

// Authentication (Public)
Route::get('/Login/Index_DangNhap', [LoginController::class, 'index'])->name('login.index');
Route::post('/Login/Login', [LoginController::class, 'login'])->name('login.post');
Route::get('/Login/SignOut', [LoginController::class, 'signOut'])->name('login.signout');
Route::get('/Register/Index_DangKy', [RegisterController::class, 'index'])->name('register.index');
Route::post('/Register/DangKy', [RegisterController::class, 'dangKy'])->name('register.post');

// ============================================================
// Routes yêu cầu đăng nhập (bất kỳ vai trò) - Middleware: user.auth
// ============================================================
Route::middleware('user.auth')->group(function () {

    // Booking Flow
    Route::get('/DatVe/ChonSuat/{idPhim}', [DatVeController::class, 'chonSuat'])->name('datve.chonsuat');
    Route::get('/DatVe/GetTicketSelection', [DatVeController::class, 'getTicketSelection'])->name('datve.ticketselection');
    Route::get('/DatVe/GetSeatMap', [DatVeController::class, 'getSeatMap'])->name('datve.seatmap');
    Route::post('/DatVe/ConfirmSeats', [DatVeController::class, 'confirmSeats'])->name('datve.confirmseats');

    // Payment & Checkout
    Route::get('/ThanhToan/Index', [ThanhToanController::class, 'index'])->name('thanhtoan.index');
    Route::post('/ThanhToan/ChonVoucher', [ThanhToanController::class, 'chonVoucher'])->name('thanhtoan.chonvoucher');
    Route::post('/ThanhToan/CancelTransaction', [ThanhToanController::class, 'cancelTransaction'])->name('thanhtoan.cancel');
    Route::post('/ThanhToan/SendOtp', [ThanhToanController::class, 'sendOtp'])->name('thanhtoan.sendotp');
    Route::post('/ThanhToan/ProcessPayment', [ThanhToanController::class, 'processPayment'])->name('thanhtoan.process');
    Route::get('/ThanhToan/VnPayReturn', [ThanhToanController::class, 'vnpayReturn'])->name('thanhtoan.vnpay.return');
    Route::get('/ThanhToan/MoMoReturn', [ThanhToanController::class, 'momoReturn'])->name('thanhtoan.momo.return');
    Route::get('/ThanhToan/PaymentSuccess/{orderId}', [ThanhToanController::class, 'paymentSuccess'])->name('thanhtoan.success');
    Route::get('/ThanhToan/CheckIn/{chiTietVeId}', [ThanhToanController::class, 'checkIn'])->name('thanhtoan.checkin');

    // Customer History & Profile
    Route::get('/LichSuGiaoDich/LichSuDatVe', [LichSuGiaoDichController::class, 'lichSuDatVe'])->name('lichsu.datve');
    Route::get('/ThongTinCaNhan/Index', [ThongTinCaNhanController::class, 'index'])->name('thongtincanhan.index');
    Route::post('/ThongTinCaNhan/CapNhat', [ThongTinCaNhanController::class, 'capNhatThongTin'])->name('thongtincanhan.capnhat');
    Route::get('/ThongTinCaNhan/DoiMatKhau', [ThongTinCaNhanController::class, 'doiMatKhau'])->name('thongtincanhan.doimatkhau');
    Route::post('/ThongTinCaNhan/DoiMatKhau', [ThongTinCaNhanController::class, 'doiMatKhauPost'])->name('thongtincanhan.doimatkhau.post');

    // Staff Customer Support
    Route::get('/HoTroKhachHang/Index', [HoTroKhachHangController::class, 'index'])->name('hotro.index');
    Route::post('/HoTroKhachHang/XacNhanTichDiem', [HoTroKhachHangController::class, 'xacNhanTichDiem'])->name('hotro.tichdiem');

    // Promotions & Feedback
    Route::get('/MgdbPromotion/Index', [MgdbPromotionController::class, 'index'])->name('promotion.index');
    Route::post('/MgdbPromotion/Claim', [MgdbPromotionController::class, 'claimVoucher'])->name('promotion.claim');
    Route::get('/MgdbCustomerFeedback/Index', [MgdbCustomerFeedbackController::class, 'index'])->name('feedback.index');
    Route::post('/MgdbCustomerFeedback/Submit', [MgdbCustomerFeedbackController::class, 'submitFeedback'])->name('feedback.submit');
    Route::get('/Neo4j/Index', [Neo4jController::class, 'index'])->name('neo4j.index');
});

// ============================================================
// Routes chỉ dành cho Admin - Middleware: admin.auth
// ============================================================
Route::middleware('admin.auth')->group(function () {

    // Admin Functions
    Route::prefix('ChucNang_Admin')->group(function () {
        Route::get('/QuanLyAdmin', [ChucNangAdminController::class, 'quanLyAdmin'])->name('admin.quanly');
        Route::get('/DanhSachPhim_Admin', [ChucNangAdminController::class, 'danhSachPhimAdmin'])->name('admin.danhsachphim');
        Route::get('/ThemPhim', [ChucNangAdminController::class, 'themPhim'])->name('admin.themphim');
        Route::post('/ThemPhim', [ChucNangAdminController::class, 'themPhimPost'])->name('admin.themphim.post');
        Route::get('/Edit/{id}', [ChucNangAdminController::class, 'edit'])->name('admin.edit');
        Route::post('/Edit/{id}', [ChucNangAdminController::class, 'editPost'])->name('admin.edit.post');
        Route::post('/Xoa/{id}', [ChucNangAdminController::class, 'xoa'])->name('admin.xoa');
        Route::get('/ThemLichChieu', [ChucNangAdminController::class, 'themLichChieu'])->name('admin.themlichchieu');
        Route::post('/ThemLichChieu', [ChucNangAdminController::class, 'themLichChieuPost'])->name('admin.themlichchieu.post');
    });

    // Admin User Management
    Route::prefix('quanlynguoidung')->group(function () {
        Route::get('/QuanLyNguoiDung', [QuanLyNguoiDungController::class, 'index'])->name('admin.nguoidung');
        Route::post('/ThayDoiQuyen/{id}', [QuanLyNguoiDungController::class, 'thayDoiQuyen'])->name('admin.nguoidung.doiquyen');
        Route::post('/XoaUser/{id}', [QuanLyNguoiDungController::class, 'xoaUser'])->name('admin.nguoidung.xoa');
    });

    // Admin Revenue Reports
    Route::prefix('baocaodoanhthu')->group(function () {
        Route::get('/ThongKeTong', [BaoCaoDoanhThuController::class, 'thongKeTong'])->name('admin.baocao');
        Route::get('/ChiTietTheoRap/{rapId}', [BaoCaoDoanhThuController::class, 'chiTietTheoRap'])->name('admin.baocao.rap');
    });
});
