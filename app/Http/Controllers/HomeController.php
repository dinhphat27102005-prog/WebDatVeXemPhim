<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phim;
use App\Models\TheLoai;
use App\Models\RapChieu;
use App\Models\LichChieu;
use App\Models\NhatKyHoatDong;

class HomeController extends Controller
{
    public function landingPage()
    {
        return redirect()->route('home.phimdangchieu');
    }

    public function phimDangChieu()
    {
        $topPhim = Phim::with('theLoai')
            ->where('TrangThai', 'Dang Chieu')
            ->orderBy('NgayKhoiChieu', 'desc')
            ->take(4)
            ->get();

        $dsphim = Phim::with('theLoai')
            ->where('TrangThai', 'Dang Chieu')
            ->orderBy('NgayKhoiChieu', 'desc')
            ->paginate(8)
            ->withQueryString();

        $theLoais = TheLoai::orderBy('TenTheLoai')->get();
        $rapChieus = RapChieu::orderBy('TenRap')->get();

        return view('home.phimdangchieu', compact('dsphim', 'topPhim', 'theLoais', 'rapChieus'));
    }

    public function chiTietPhim($id)
    {
        $phim = Phim::with(['theLoai', 'lichChieus.phongChieu.rapChieu'])
            ->findOrFail($id);

        $now = now();
        $lichChieus = LichChieu::with(['phongChieu.rapChieu'])
            ->where('PhimID', $id)
            ->where('TrangThai', 'Hoat Dong')
            ->where('ThoiGianBatDau', '>=', $now->copy()->subHours(2))
            ->orderBy('ThoiGianBatDau')
            ->get();

        NhatKyHoatDong::ghiLog('VIEW_MOVIE_DETAIL', "Xem chi tiết phim: {$phim->TenPhim} (ID={$id})", 'SUCCESS', 'Home', 'chiTietPhim');

        return view('home.chitietphim', compact('phim', 'lichChieus'));
    }

    public function phimTheoTheLoai($id)
    {
        $theloai = TheLoai::findOrFail($id);
        $dsPhim = Phim::with('theLoai')
            ->where('MaTheLoai', $id)
            ->where('TrangThai', 'Dang Chieu')
            ->orderBy('ThoiLuong')
            ->paginate(8)
            ->withQueryString();

        NhatKyHoatDong::ghiLog('VIEW_MOVIE_BY_GENRE', "Xem phim theo thể loại: {$theloai->TenTheLoai} (MaTheLoai={$id})", 'SUCCESS', 'Home', 'phimTheoTheLoai');

        return view('home.phimtheotheloai', compact('theloai', 'dsPhim'));
    }

    public function phimTheoRap($id)
    {
        $rap = RapChieu::findOrFail($id);

        // Find movies with showtimes in this cinema
        $phimIds = LichChieu::whereHas('phongChieu', function ($q) use ($id) {
            $q->where('RapID', $id);
        })->where('TrangThai', 'Hoat Dong')
          ->distinct()
          ->pluck('PhimID');

        $dsPhim = Phim::with('theLoai')
            ->whereIn('PhimID', $phimIds)
            ->where('TrangThai', 'Dang Chieu')
            ->paginate(8)
            ->withQueryString();

        NhatKyHoatDong::ghiLog('VIEW_MOVIE_BY_CINEMA', "Xem phim theo rạp: {$rap->TenRap} (RapID={$id})", 'SUCCESS', 'Home', 'phimTheoRap');

        return view('home.phimtheorap', compact('rap', 'dsPhim'));
    }

    public function timKiemPhim(Request $request)
    {
        $keyword = trim($request->input('tenphim', ''));
        $query = Phim::with('theLoai')->where('TrangThai', 'Dang Chieu');

        if (!empty($keyword)) {
            $query->where('TenPhim', 'like', "%{$keyword}%");
        }

        $dsPhim = $query->orderBy('NgayKhoiChieu', 'desc')->paginate(9)->withQueryString();

        return view('home.timkiemphim', compact('dsPhim', 'keyword'));
    }

    public function gioiThieu()
    {
        return view('home.gioithieu');
    }

    public function chinhSachTichDiem()
    {
        return view('home.chinhsachtichdiem');
    }

    public function contact()
    {
        return view('home.contact');
    }
}
