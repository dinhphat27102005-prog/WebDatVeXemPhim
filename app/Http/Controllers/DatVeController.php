<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phim;
use App\Models\LichChieu;
use App\Models\RapChieu;
use App\Models\PhongChieu;
use App\Models\GheNgoi;
use App\Models\TienVe;
use App\Models\ChiTietVe;
use App\Models\KhoaGheTamThoi;
use App\Models\KhachHang;
use App\Models\NhatKyHoatDong;

class DatVeController extends Controller
{
    public function chonSuat($idPhim)
    {
        if (!session()->has('USER_SESSION')) {
            return redirect()->route('login.index')->with('error', 'Vui lòng đăng nhập để tiến hành đặt vé!');
        }

        $phim = Phim::findOrFail($idPhim);

        $now = now();
        $rawShowtimes = LichChieu::with(['phongChieu.rapChieu'])
            ->where('PhimID', $idPhim)
            ->where('TrangThai', 'Hoat Dong')
            ->where('ThoiGianBatDau', '>=', $now->copy()->subHours(1))
            ->orderBy('ThoiGianBatDau')
            ->get();

        if ($rawShowtimes->isEmpty()) {
            return view('datve.emptyschedule', compact('phim'));
        }

        // Distinct dates
        $cacNgayChieu = $rawShowtimes->map(function ($item) {
            return $item->ThoiGianBatDau->format('Y-m-d');
        })->unique()->values();

        // Distinct cities
        $danhSachThanhPho = $rawShowtimes->map(function ($item) {
            return $item->phongChieu->rapChieu->ThanhPho ?? 'Toàn quốc';
        })->unique()->values();

        // Group showtimes by Date -> Cinema
        $lichChieuTheoNgay = [];
        foreach ($cacNgayChieu as $ngayStr) {
            $suatTrongNgay = $rawShowtimes->filter(function ($item) use ($ngayStr) {
                return $item->ThoiGianBatDau->format('Y-m-d') === $ngayStr;
            });

            $rapGroups = [];
            foreach ($suatTrongNgay->groupBy(fn($i) => $i->phongChieu->rapChieu->RapID) as $rapId => $items) {
                $rap = $items->first()->phongChieu->rapChieu;
                $rapGroups[] = [
                    'RapID' => $rap->RapID,
                    'TenRap' => $rap->TenRap,
                    'DiaChi' => $rap->DiaChi,
                    'ThanhPho' => $rap->ThanhPho,
                    'DanhSachSuatChieu' => $items->sortBy('ThoiGianBatDau')->map(function ($s) {
                        return [
                            'LichChieuID' => $s->LichChieuID,
                            'GioChieu' => $s->ThoiGianBatDau->format('H:i'),
                            'DinhDang' => $s->DinhDang,
                            'TenPhong' => $s->phongChieu->TenPhong
                        ];
                    })->values()
                ];
            }
            $lichChieuTheoNgay[$ngayStr] = $rapGroups;
        }

        NhatKyHoatDong::ghiLog('VIEW_SHOWTIME', "Xem suất chiếu phim: {$phim->TenPhim} (ID={$idPhim})", 'SUCCESS', 'DatVe', 'chonSuat');

        return view('datve.chonsuat', compact('phim', 'cacNgayChieu', 'danhSachThanhPho', 'lichChieuTheoNgay'));
    }

    public function getTicketSelection(Request $request)
    {
        $lichChieuId = $request->input('lichChieuId');
        $lich = LichChieu::with(['phim', 'phongChieu.rapChieu'])->findOrFail($lichChieuId);
        $ticketTypes = TienVe::all();

        return view('datve._ticketselection', compact('lich', 'ticketTypes'));
    }

    public function getSeatMap(Request $request)
    {
        $lichChieuId = $request->input('lichChieuId');
        $qtyNorm = (int)$request->input('qtyNorm', 0);
        $qtyCouple = (int)$request->input('qtyCouple', 0);

        $lich = LichChieu::findOrFail($lichChieuId);
        $phongId = $lich->PhongID;

        $seats = GheNgoi::where('PhongID', $phongId)
            ->orderBy('HangGhe')
            ->orderBy('SoGhe')
            ->get();

        // Booked seats
        $bookedSeatIds = ChiTietVe::where('LichChieuID', $lichChieuId)
            ->pluck('GheID')
            ->toArray();

        // Locked seats (active locks)
        $now = now();
        $userSession = session('USER_SESSION');
        $currentKhachId = null;
        if ($userSession) {
            $khach = KhachHang::where('UserID', $userSession['UserID'])->first();
            $currentKhachId = $khach ? $khach->KhachHangID : null;
        }

        // Clean up expired locks first
        KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
            ->where('ThoiGianHetHan', '<', $now)
            ->delete();

        $lockedSeats = KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
            ->where('ThoiGianHetHan', '>=', $now)
            ->get();

        $lockedSeatIds = $lockedSeats->pluck('GheID')->toArray();

        $prices = TienVe::pluck('GiaTien', 'LoaiGhe')->toArray();

        $listSeat = $seats->map(function ($g) use ($bookedSeatIds, $lockedSeatIds, $prices) {
            $status = 0; // Available
            if (in_array($g->GheID, $bookedSeatIds)) {
                $status = 1; // Booked
            } elseif (in_array($g->GheID, $lockedSeatIds)) {
                $status = 2; // Locked
            }

            return [
                'GheID' => $g->GheID,
                'MaGhe' => $g->MaGhe,
                'HangGhe' => $g->HangGhe,
                'SoGhe' => $g->SoGhe,
                'LoaiGhe' => $g->LoaiGhe,
                'GiaVe' => $prices[$g->LoaiGhe] ?? 95000,
                'TrangThai' => $status
            ];
        });

        return view('datve._seatmap', [
            'lichChieuId' => $lichChieuId,
            'danhSachGhe' => $listSeat,
            'qtyNorm' => $qtyNorm,
            'qtyCouple' => $qtyCouple
        ]);
    }

    public function confirmSeats(Request $request)
    {
        if (!session()->has('USER_SESSION')) {
            return redirect()->route('login.index')->with('error', 'Vui lòng đăng nhập!');
        }

        $lichChieuId = $request->input('lichChieuId');
        $seatIdsStr = $request->input('seatIds');

        if (empty($seatIdsStr)) {
            return back()->with('error', 'Vui lòng chọn ít nhất 1 ghế trước khi tiếp tục!');
        }

        $seatIds = array_map('intval', explode(',', $seatIdsStr));

        // 1. Kiểm tra ghế đã bán chưa
        $daBan = ChiTietVe::where('LichChieuID', $lichChieuId)
            ->whereIn('GheID', $seatIds)
            ->exists();

        if ($daBan) {
            return back()->with('error', 'Ghế bạn chọn vừa được mua thành công bởi khách hàng khác. Vui lòng chọn ghế khác!');
        }

        $userSession = session('USER_SESSION');
        $khachHang = KhachHang::where('UserID', $userSession['UserID'])->first();
        $khachHangId = $khachHang ? $khachHang->KhachHangID : null;

        // 2. Xóa các khóa cũ đã hết hạn
        $now = now();
        KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
            ->where('ThoiGianHetHan', '<', $now)
            ->delete();

        // 3. Kiểm tra ghế có đang bị người khác khóa không
        $dangKhoaBoiNguoiKhac = KhoaGheTamThoi::where('LichChieuID', $lichChieuId)
            ->whereIn('GheID', $seatIds)
            ->where('KhachHangID', '!=', $khachHangId)
            ->where('ThoiGianHetHan', '>=', $now)
            ->exists();

        if ($dangKhoaBoiNguoiKhac) {
            return back()->with('error', 'Ghế vừa được người khác nhanh tay chọn trước. Vui lòng chọn ghế khác!');
        }

        // 4. Khóa ghế tạm thời trong 180 giây (3 phút)
        $expireAt = $now->copy()->addSeconds(180);
        foreach ($seatIds as $gid) {
            KhoaGheTamThoi::updateOrCreate(
                ['LichChieuID' => $lichChieuId, 'GheID' => $gid],
                [
                    'KhachHangID' => $khachHangId,
                    'ThoiGianKhoa' => $now,
                    'ThoiGianHetHan' => $expireAt
                ]
            );
        }

        NhatKyHoatDong::ghiLog('LOCK_SEATS', "Khóa tạm thời các ghế: {$seatIdsStr} (LichChieuID={$lichChieuId})", 'SUCCESS', 'DatVe', 'confirmSeats');

        return redirect()->route('thanhtoan.index', [
            'lichChieuId' => $lichChieuId,
            'lockedSeatIds' => $seatIdsStr
        ]);
    }
}
