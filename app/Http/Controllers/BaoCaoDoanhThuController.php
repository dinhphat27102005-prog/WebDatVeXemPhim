<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DonDatVe;
use App\Models\ChiTietVe;
use App\Models\Phim;
use App\Models\RapChieu;
use App\Models\LichChieu;

class BaoCaoDoanhThuController extends Controller
{
    private function checkAdmin()
    {
        $user = session('USER_SESSION');
        if (!$user || $user['GroupID'] != '1') {
            abort(403, 'Bạn không có quyền truy cập trang Báo cáo!');
        }
    }

    public function thongKeTong()
    {
        $this->checkAdmin();

        $tongDoanhThu = DonDatVe::where('TrangThaiDonHang', 'Đã thanh toán')->sum('TongTienDonHang') ?: 0;
        $tongVeDaBan = ChiTietVe::whereHas('donDatVe', function ($q) {
            $q->where('TrangThaiDonHang', 'Đã thanh toán');
        })->count();

        $soPhim = Phim::count();
        $soRap = RapChieu::count();

        // Top 5 phim doanh thu cao nhất
        $topPhimRaw = DB::table('chi_tiet_ve as v')
            ->join('don_dat_ve as d', 'v.DonDatVeID', '=', 'd.DonDatVeID')
            ->join('lich_chieu as lc', 'v.LichChieuID', '=', 'lc.LichChieuID')
            ->join('phim as p', 'lc.PhimID', '=', 'p.PhimID')
            ->join('tienve as tv', 'v.LoaiGhe', '=', 'tv.LoaiGhe')
            ->where('d.TrangThaiDonHang', 'Đã thanh toán')
            ->select(
                'p.PhimID',
                'p.TenPhim',
                DB::raw('COUNT(v.ChiTietVeID) as VeBan'),
                DB::raw('SUM(tv.GiaTien) as DoanhThu')
            )
            ->groupBy('p.PhimID', 'p.TenPhim')
            ->orderByDesc('DoanhThu')
            ->take(5)
            ->get();

        $sumTop = $topPhimRaw->sum('DoanhThu') ?: 1;
        $topPhim = $topPhimRaw->map(function ($item) use ($sumTop) {
            $item->TyLe = round(($item->DoanhThu / $sumTop) * 100, 1);
            return $item;
        });

        // Doanh thu theo rạp
        $rapList = RapChieu::all();
        $theoRap = $rapList->map(function ($rap) {
            $veBan = ChiTietVe::whereHas('donDatVe', function ($q) {
                $q->where('TrangThaiDonHang', 'Đã thanh toán');
            })->whereHas('lichChieu.phongChieu', function ($q) use ($rap) {
                $q->where('RapID', $rap->RapID);
            })->count();

            $doanhThu = DB::table('chi_tiet_ve as v')
                ->join('don_dat_ve as d', 'v.DonDatVeID', '=', 'd.DonDatVeID')
                ->join('lich_chieu as lc', 'v.LichChieuID', '=', 'lc.LichChieuID')
                ->join('phong_chieu as pc', 'lc.PhongID', '=', 'pc.PhongID')
                ->join('tienve as tv', 'v.LoaiGhe', '=', 'tv.LoaiGhe')
                ->where('d.TrangThaiDonHang', 'Đã thanh toán')
                ->where('pc.RapID', $rap->RapID)
                ->sum('tv.GiaTien') ?: 0;

            $suatChieu = LichChieu::whereHas('phongChieu', function ($q) use ($rap) {
                $q->where('RapID', $rap->RapID);
            })->count();

            return (object)[
                'RapID' => $rap->RapID,
                'TenRap' => $rap->TenRap,
                'DiaChi' => $rap->DiaChi,
                'ThanhPho' => $rap->ThanhPho,
                'SuatChieu' => $suatChieu,
                'VeBan' => $veBan,
                'DoanhThu' => $doanhThu
            ];
        })->sortByDesc('DoanhThu')->values();

        return view('baocaodoanhthu.thongketong', compact(
            'tongDoanhThu', 'tongVeDaBan', 'soPhim', 'soRap', 'topPhim', 'theoRap'
        ));
    }

    public function chiTietTheoRap($rapId)
    {
        $this->checkAdmin();

        $rap = RapChieu::findOrFail($rapId);

        $orders = DonDatVe::with(['khachHang', 'chiTietVes.lichChieu.phim', 'chiTietVes.gheNgoi'])
            ->where('TrangThaiDonHang', 'Đã thanh toán')
            ->whereHas('chiTietVes.lichChieu.phongChieu', function ($q) use ($rapId) {
                $q->where('RapID', $rapId);
            })
            ->orderBy('ThoiGianDat', 'desc')
            ->get();

        return view('baocaodoanhthu.chittiettheorap', compact('rap', 'orders'));
    }
}
