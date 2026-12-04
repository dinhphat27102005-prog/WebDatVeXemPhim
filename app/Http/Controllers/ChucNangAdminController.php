<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phim;
use App\Models\TheLoai;
use App\Models\RapChieu;
use App\Models\PhongChieu;
use App\Models\LichChieu;
use App\Models\DonDatVe;
use App\Models\ChiTietVe;
use App\Models\NguoiDung;
use App\Models\NhatKyHoatDong;

class ChucNangAdminController extends Controller
{
    private function checkAdmin()
    {
        $user = session('USER_SESSION');
        if (!$user || $user['GroupID'] != '1') {
            abort(403, 'Bạn không có quyền truy cập trang Quản trị!');
        }
    }

    public function quanLyAdmin()
    {
        $this->checkAdmin();

        $tongPhim = Phim::count();
        $tongRap = RapChieu::count();
        $tongDonHang = DonDatVe::where('TrangThaiDonHang', 'Đã thanh toán')->count();
        $tongDoanhThu = DonDatVe::where('TrangThaiDonHang', 'Đã thanh toán')->sum('TongTienDonHang');
        $tongNguoiDung = NguoiDung::count();

        $recentOrders = DonDatVe::with('khachHang')
            ->orderBy('ThoiGianDat', 'desc')
            ->take(6)
            ->get();

        $recentLogs = NhatKyHoatDong::orderBy('ThoiGian', 'desc')
            ->take(8)
            ->get();

        return view('chucnang_admin.quanlyadmin', compact(
            'tongPhim', 'tongRap', 'tongDonHang', 'tongDoanhThu', 'tongNguoiDung', 'recentOrders', 'recentLogs'
        ));
    }

    public function danhSachPhimAdmin()
    {
        $this->checkAdmin();

        $dsphim = Phim::with('theLoai')
            ->orderBy('NgayKhoiChieu', 'desc')
            ->paginate(10);

        return view('chucnang_admin.danhsachphim_admin', compact('dsphim'));
    }

    public function themPhim()
    {
        $this->checkAdmin();

        $theLoais = TheLoai::orderBy('TenTheLoai')->get();
        return view('chucnang_admin.themphim', compact('theLoais'));
    }

    public function themPhimPost(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'TenPhim' => 'required|string|max:255',
            'MoTa' => 'nullable|string',
            'NgayKhoiChieu' => 'nullable|date',
            'ThoiLuong' => 'nullable|integer',
            'DaoDien' => 'nullable|string|max:255',
            'PhanLoaiDoTuoi' => 'nullable|string|max:50',
            'MaTheLoai' => 'nullable|integer',
            'fileUpload' => 'nullable|image|max:5120'
        ]);

        $fileName = '001.png';
        if ($request->hasFile('fileUpload')) {
            $file = $request->file('fileUpload');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('anhphim'), $fileName);
        }

        $phim = Phim::create([
            'TenPhim' => $request->input('TenPhim'),
            'MoTa' => $request->input('MoTa'),
            'NgayKhoiChieu' => $request->input('NgayKhoiChieu'),
            'ThoiLuong' => $request->input('ThoiLuong', 120),
            'DaoDien' => $request->input('DaoDien'),
            'PhanLoaiDoTuoi' => $request->input('PhanLoaiDoTuoi', '18+'),
            'Poster' => $fileName,
            'TrangThai' => $request->input('TrangThai', 'Dang Chieu'),
            'MaTheLoai' => $request->input('MaTheLoai')
        ]);

        NhatKyHoatDong::ghiLog('ADD_MOVIE', "Admin thêm phim: {$phim->TenPhim}", 'SUCCESS', 'ChucNangAdmin', 'themPhimPost');

        return redirect()->route('admin.danhsachphim')->with('success', "Thêm phim '{$phim->TenPhim}' thành công!");
    }

    public function edit($id)
    {
        $this->checkAdmin();

        $phim = Phim::findOrFail($id);
        $theLoais = TheLoai::orderBy('TenTheLoai')->get();

        return view('chucnang_admin.edit', compact('phim', 'theLoais'));
    }

    public function editPost(Request $request, $id)
    {
        $this->checkAdmin();

        $phim = Phim::findOrFail($id);

        $request->validate([
            'TenPhim' => 'required|string|max:255',
            'MoTa' => 'nullable|string',
            'NgayKhoiChieu' => 'nullable|date',
            'ThoiLuong' => 'nullable|integer',
            'DaoDien' => 'nullable|string|max:255',
            'PhanLoaiDoTuoi' => 'nullable|string|max:50',
            'TrangThai' => 'required|string',
            'MaTheLoai' => 'nullable|integer',
            'PosterFile' => 'nullable|image|max:5120'
        ]);

        if ($request->hasFile('PosterFile')) {
            $file = $request->file('PosterFile');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('anhphim'), $fileName);
            $phim->Poster = $fileName;
        }

        $phim->TenPhim = $request->input('TenPhim');
        $phim->MoTa = $request->input('MoTa');
        $phim->NgayKhoiChieu = $request->input('NgayKhoiChieu');
        $phim->ThoiLuong = $request->input('ThoiLuong');
        $phim->DaoDien = $request->input('DaoDien');
        $phim->PhanLoaiDoTuoi = $request->input('PhanLoaiDoTuoi');
        $phim->TrangThai = $request->input('TrangThai');
        $phim->MaTheLoai = $request->input('MaTheLoai');
        $phim->save();

        NhatKyHoatDong::ghiLog('EDIT_MOVIE', "Admin cập nhật phim ID {$id}: {$phim->TenPhim}", 'SUCCESS', 'ChucNangAdmin', 'editPost');

        return redirect()->route('admin.danhsachphim')->with('success', "Cập nhật phim '{$phim->TenPhim}' thành công!");
    }

    public function xoa($id)
    {
        $this->checkAdmin();

        $phim = Phim::findOrFail($id);
        $phim->TrangThai = ($phim->TrangThai === 'Dang Chieu') ? 'Ngung Chieu' : 'Dang Chieu';
        $phim->save();

        NhatKyHoatDong::ghiLog('TOGGLE_MOVIE_STATUS', "Đổi trạng thái phim: {$phim->TenPhim} ({$phim->TrangThai})", 'SUCCESS', 'ChucNangAdmin', 'xoa');

        return redirect()->route('admin.danhsachphim')->with('success', "Đã cập nhật trạng thái phim '{$phim->TenPhim}' sang '{$phim->TrangThai}'!");
    }

    public function themLichChieu(Request $request)
    {
        $this->checkAdmin();

        $phimId = $request->input('phimId');
        $danhSachPhim = Phim::where('TrangThai', 'Dang Chieu')->get();
        $danhSachRap = RapChieu::with('phongChieus')->get();

        $currentPhim = null;
        $lichChieuHienTai = [];
        if ($phimId) {
            $currentPhim = Phim::find($phimId);
            $lichChieuHienTai = LichChieu::with(['phongChieu.rapChieu'])
                ->where('PhimID', $phimId)
                ->orderBy('ThoiGianBatDau', 'desc')
                ->take(20)
                ->get();
        }

        return view('chucnang_admin.themlichchieu', compact(
            'danhSachPhim', 'danhSachRap', 'phimId', 'currentPhim', 'lichChieuHienTai'
        ));
    }

    public function themLichChieuPost(Request $request)
    {
        $this->checkAdmin();

        $request->validate([
            'PhimID' => 'required|exists:phim,PhimID',
            'PhongID' => 'required|exists:phong_chieu,PhongID',
            'NgayChieu' => 'required|date',
            'GioChieu' => 'required',
            'DinhDang' => 'required|string'
        ]);

        $thoiGianBatDau = $request->input('NgayChieu') . ' ' . $request->input('GioChieu') . ':00';

        $phim = Phim::find($request->input('PhimID'));

        $lich = LichChieu::create([
            'PhimID' => $request->input('PhimID'),
            'PhongID' => $request->input('PhongID'),
            'ThoiGianBatDau' => $thoiGianBatDau,
            'DinhDang' => $request->input('DinhDang'),
            'TrangThai' => 'Hoat Dong'
        ]);

        NhatKyHoatDong::ghiLog('ADD_SHOWTIME', "Thêm suất chiếu cho phim {$phim->TenPhim} lúc {$thoiGianBatDau}", 'SUCCESS', 'ChucNangAdmin', 'themLichChieuPost');

        return redirect()->route('admin.themlichchieu', ['phimId' => $request->input('PhimID')])
            ->with('success', "Đã thêm suất chiếu mới thành công!");
    }
}
