<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class MovanaCinemaSeeder extends Seeder
{
    /**
     * Nạp dữ liệu mẫu cho hệ thống MOVANA Cinema.
     * Chạy bằng lệnh: php artisan db:seed --class=MovanaCinemaSeeder
     */
    public function run(): void
    {
        $now = Carbon::now();

        // =============================================
        // 1. THỂ LOẠI PHIM
        // =============================================
        $theloais = [
            ['TenTheLoai' => 'Hành Động', 'created_at' => $now, 'updated_at' => $now],
            ['TenTheLoai' => 'Kinh Dị',   'created_at' => $now, 'updated_at' => $now],
            ['TenTheLoai' => 'Hài Hước',  'created_at' => $now, 'updated_at' => $now],
            ['TenTheLoai' => 'Tình Cảm',  'created_at' => $now, 'updated_at' => $now],
            ['TenTheLoai' => 'Hoạt Hình', 'created_at' => $now, 'updated_at' => $now],
            ['TenTheLoai' => 'Viễn Tưởng','created_at' => $now, 'updated_at' => $now],
            ['TenTheLoai' => 'Tâm Lý',    'created_at' => $now, 'updated_at' => $now],
            ['TenTheLoai' => 'Phiêu Lưu', 'created_at' => $now, 'updated_at' => $now],
        ];
        DB::table('theloai')->insert($theloais);

        // =============================================
        // 2. NHÓM NGƯỜI DÙNG (Phân quyền)
        // =============================================
        DB::table('nhomnguoidung')->insert([
            ['Name' => 'Admin',    'created_at' => $now, 'updated_at' => $now],
            ['Name' => 'Customer', 'created_at' => $now, 'updated_at' => $now],
            ['Name' => 'Staff',    'created_at' => $now, 'updated_at' => $now],
        ]);

        // =============================================
        // 3. TÀI KHOẢN NGƯỜI DÙNG
        // =============================================
        DB::table('nguoidung')->insert([
            ['UserName' => 'admin',    'PassWord' => Hash::make('admin123'), 'Name' => 'Quản Trị Viên', 'GroupID' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['UserName' => 'staff_lan','PassWord' => Hash::make('staff123'), 'Name' => 'Nguyễn Thị Lan','GroupID' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['UserName' => 'kh1_long', 'PassWord' => Hash::make('kh123'),   'Name' => 'Trần Văn Long',  'GroupID' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['UserName' => 'kh2_mai',  'PassWord' => Hash::make('kh123'),   'Name' => 'Lê Thị Mai',     'GroupID' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['UserName' => 'kh3_hung', 'PassWord' => Hash::make('kh123'),   'Name' => 'Phạm Văn Hùng',  'GroupID' => 2, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // =============================================
        // 4. THÔNG TIN KHÁCH HÀNG
        // =============================================
        DB::table('khach_hang')->insert([
            ['UserID' => 3, 'HoTen' => 'Trần Văn Long',  'SoDienThoai' => '0901111111', 'Email' => 'long@email.com',  'DiemThanhVien' => 50,  'created_at' => $now, 'updated_at' => $now],
            ['UserID' => 4, 'HoTen' => 'Lê Thị Mai',     'SoDienThoai' => '0902222222', 'Email' => 'mai@email.com',   'DiemThanhVien' => 30,  'created_at' => $now, 'updated_at' => $now],
            ['UserID' => 5, 'HoTen' => 'Phạm Văn Hùng',  'SoDienThoai' => '0903333333', 'Email' => 'hung@email.com',  'DiemThanhVien' => 20,  'created_at' => $now, 'updated_at' => $now],
        ]);

        // =============================================
        // 5. RẠP CHIẾU PHIM
        // =============================================
        DB::table('rap_chieu')->insert([
            ['MaRap' => 'CGV01', 'TenRap' => 'CGV Tân Phú',       'DiaChi' => 'Sense City, 2 Hòa Bình, Tân Phú',    'ThanhPho' => 'TP.HCM', 'created_at' => $now, 'updated_at' => $now],
            ['MaRap' => 'CGV02', 'TenRap' => 'CGV Landmark 81',   'DiaChi' => '720A Điện Biên Phủ, Bình Thạnh',     'ThanhPho' => 'TP.HCM', 'created_at' => $now, 'updated_at' => $now],
            ['MaRap' => 'LOT01', 'TenRap' => 'Lotte Gò Vấp',      'DiaChi' => '242 Nguyễn Văn Lượng, Gò Vấp',       'ThanhPho' => 'TP.HCM', 'created_at' => $now, 'updated_at' => $now],
            ['MaRap' => 'GAL01', 'TenRap' => 'Galaxy Nguyễn Du',  'DiaChi' => '116 Nguyễn Du, Quận 1',              'ThanhPho' => 'TP.HCM', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // =============================================
        // 6. PHÒNG CHIẾU
        // =============================================
        $phongs = [];
        for ($rap = 1; $rap <= 4; $rap++) {
            for ($p = 1; $p <= 2; $p++) {
                $phongs[] = [
                    'MaPhong' => "P{$rap}0{$p}",
                    'TenPhong' => "Phòng {$p}",
                    'RapID'    => $rap,
                    'SoGhe'    => 32,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }
        DB::table('phong_chieu')->insert($phongs);

        // =============================================
        // 7. GHẾ NGỒI (32 ghế/phòng – 4 hàng x 8 ghế)
        // =============================================
        $ghe = [];
        for ($phong = 1; $phong <= 8; $phong++) {
            foreach (['A','B','C','D'] as $hang) {
                for ($so = 1; $so <= 8; $so++) {
                    $loai = ($hang === 'D') ? 'VIP' : (($hang === 'C' && $so >= 4 && $so <= 5) ? 'Doi' : 'Thuong');
                    $ghe[] = [
                        'PhongID'  => $phong,
                        'HangGhe'  => $hang,
                        'SoGhe'    => $so,
                        'MaGhe'    => "{$hang}{$so}",
                        'LoaiGhe'  => $loai,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }
        DB::table('ghe_ngoi')->insert($ghe);

        // =============================================
        // 8. PHIM MẪU
        // =============================================
        DB::table('phim')->insert([
            ['MaPhim'=>'PHIM00000001','TenPhim'=>'Đất Rừng Phương Nam','MoTa'=>'Hành trình của cậu bé An trên vùng đất Nam Bộ.',          'NgayKhoiChieu'=>'2026-09-15','ThoiLuong'=>120,'DaoDien'=>'Nguyễn Quang Dũng','PhanLoaiDoTuoi'=>'P',   'Poster'=>'001.png','TrangThai'=>'Dang Chieu','MaTheLoai'=>8,'created_at'=>$now,'updated_at'=>$now],
            ['MaPhim'=>'PHIM00000002','TenPhim'=>'Kẻ Trộm Mặt Trăng 4','MoTa'=>'Gru và băng đảng Minion trở lại với nhiệm vụ mới.',       'NgayKhoiChieu'=>'2026-10-01','ThoiLuong'=>95, 'DaoDien'=>'Chris Renaud',      'PhanLoaiDoTuoi'=>'P',   'Poster'=>'002.png','TrangThai'=>'Dang Chieu','MaTheLoai'=>5,'created_at'=>$now,'updated_at'=>$now],
            ['MaPhim'=>'PHIM00000003','TenPhim'=>'Venom: Thế Giới Cuối','MoTa'=>'Eddie Brock chiến đấu trong thế giới của các Symbiote.',  'NgayKhoiChieu'=>'2026-10-25','ThoiLuong'=>110,'DaoDien'=>'Kelly Marcel',      'PhanLoaiDoTuoi'=>'C13', 'Poster'=>'003.png','TrangThai'=>'Dang Chieu','MaTheLoai'=>1,'created_at'=>$now,'updated_at'=>$now],
            ['MaPhim'=>'PHIM00000004','TenPhim'=>'Quỷ Nhập Tràng','MoTa'=>'Câu chuyện kinh dị về linh hồn oan khuất tại Việt Nam.',         'NgayKhoiChieu'=>'2026-10-10','ThoiLuong'=>100,'DaoDien'=>'Lê Thanh Sơn',      'PhanLoaiDoTuoi'=>'C16', 'Poster'=>'004.png','TrangThai'=>'Dang Chieu','MaTheLoai'=>2,'created_at'=>$now,'updated_at'=>$now],
            ['MaPhim'=>'PHIM00000005','TenPhim'=>'Joker 2: Folie À Deux','MoTa'=>'Arthur Fleck trở lại trong hành trình điên loạn mới.',   'NgayKhoiChieu'=>'2026-10-04','ThoiLuong'=>138,'DaoDien'=>'Todd Phillips',     'PhanLoaiDoTuoi'=>'C18', 'Poster'=>'005.png','TrangThai'=>'Dang Chieu','MaTheLoai'=>7,'created_at'=>$now,'updated_at'=>$now],
        ]);

        // =============================================
        // 9. LỊCH CHIẾU MẪU
        // =============================================
        DB::table('lich_chieu')->insert([
            ['PhimID'=>1,'PhongID'=>1,'ThoiGianBatDau'=>'2026-10-31 09:00:00','DinhDang'=>'2D','TrangThai'=>'Hoat Dong','created_at'=>$now,'updated_at'=>$now],
            ['PhimID'=>1,'PhongID'=>1,'ThoiGianBatDau'=>'2026-10-31 14:00:00','DinhDang'=>'2D','TrangThai'=>'Hoat Dong','created_at'=>$now,'updated_at'=>$now],
            ['PhimID'=>2,'PhongID'=>2,'ThoiGianBatDau'=>'2026-10-31 10:30:00','DinhDang'=>'3D','TrangThai'=>'Hoat Dong','created_at'=>$now,'updated_at'=>$now],
            ['PhimID'=>3,'PhongID'=>3,'ThoiGianBatDau'=>'2026-10-31 19:30:00','DinhDang'=>'3D','TrangThai'=>'Hoat Dong','created_at'=>$now,'updated_at'=>$now],
            ['PhimID'=>4,'PhongID'=>4,'ThoiGianBatDau'=>'2026-10-31 20:00:00','DinhDang'=>'2D','TrangThai'=>'Hoat Dong','created_at'=>$now,'updated_at'=>$now],
        ]);

        // =============================================
        // 10. VOUCHER KHUYẾN MÃI
        // =============================================
        DB::table('voucher')->insert([
            ['Code'=>'MOVANA50K',  'DiscountAmount'=>50000, 'HanSuDung'=>'2026-12-31','IsActive'=>true,'created_at'=>$now,'updated_at'=>$now],
            ['Code'=>'MOVANA100K', 'DiscountAmount'=>100000,'HanSuDung'=>'2026-12-31','IsActive'=>true,'created_at'=>$now,'updated_at'=>$now],
            ['Code'=>'KHAIMMOVANA','DiscountAmount'=>30000, 'HanSuDung'=>'2026-11-30','IsActive'=>true,'created_at'=>$now,'updated_at'=>$now],
        ]);
    }
}
