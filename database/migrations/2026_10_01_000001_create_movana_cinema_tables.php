<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo toàn bộ cấu trúc cơ sở dữ liệu hệ thống MOVANA Cinema.
     * Chạy bằng lệnh: php artisan migrate
     */
    public function up(): void
    {
        // 1. Bảng Thể Loại Phim
        Schema::create('theloai', function (Blueprint $table) {
            $table->bigIncrements('MaTheLoai');
            $table->string('TenTheLoai', 100);
            $table->timestamps();
        });

        // 2. Bảng Phim
        Schema::create('phim', function (Blueprint $table) {
            $table->bigIncrements('PhimID');
            $table->string('MaPhim', 20)->nullable();
            $table->string('TenPhim', 255);
            $table->text('MoTa')->nullable();
            $table->date('NgayKhoiChieu')->nullable();
            $table->integer('ThoiLuong')->nullable()->comment('Phút');
            $table->string('DaoDien', 255)->nullable();
            $table->string('PhanLoaiDoTuoi', 50)->nullable();
            $table->string('Poster', 255)->nullable();
            $table->string('TrangThai', 50)->default('Dang Chieu');
            $table->unsignedBigInteger('MaTheLoai')->nullable();
            $table->timestamps();

            $table->foreign('MaTheLoai')->references('MaTheLoai')->on('theloai')->onDelete('set null');
        });

        // 3. Bảng Nhóm Người Dùng
        Schema::create('nhomnguoidung', function (Blueprint $table) {
            $table->bigIncrements('GroupID');
            $table->string('Name', 100);
            $table->timestamps();
        });

        // 4. Bảng Người Dùng (Tài khoản đăng nhập)
        Schema::create('nguoidung', function (Blueprint $table) {
            $table->bigIncrements('UserID');
            $table->string('UserName', 100)->unique();
            $table->string('PassWord', 255);
            $table->string('Name', 255)->nullable();
            $table->unsignedBigInteger('GroupID')->default(2);
            $table->timestamps();

            $table->foreign('GroupID')->references('GroupID')->on('nhomnguoidung')->onDelete('cascade');
        });

        // 5. Bảng Khách Hàng (thông tin chi tiết)
        Schema::create('khach_hang', function (Blueprint $table) {
            $table->bigIncrements('KhachHangID');
            $table->unsignedBigInteger('UserID')->nullable()->unique();
            $table->string('HoTen', 255)->nullable();
            $table->string('SoDienThoai', 20)->nullable();
            $table->string('Email', 255)->nullable();
            $table->integer('DiemThanhVien')->default(0);
            $table->timestamps();

            $table->foreign('UserID')->references('UserID')->on('nguoidung')->onDelete('cascade');
        });

        // 6. Bảng Rạp Chiếu
        Schema::create('rap_chieu', function (Blueprint $table) {
            $table->bigIncrements('RapID');
            $table->string('MaRap', 20)->nullable();
            $table->string('TenRap', 255);
            $table->string('DiaChi', 500)->nullable();
            $table->string('ThanhPho', 100)->nullable();
            $table->timestamps();
        });

        // 7. Bảng Phòng Chiếu
        Schema::create('phong_chieu', function (Blueprint $table) {
            $table->bigIncrements('PhongID');
            $table->string('MaPhong', 20)->nullable();
            $table->string('TenPhong', 100);
            $table->unsignedBigInteger('RapID');
            $table->integer('SoGhe')->default(32);
            $table->timestamps();

            $table->foreign('RapID')->references('RapID')->on('rap_chieu')->onDelete('cascade');
        });

        // 8. Bảng Ghế Ngồi
        Schema::create('ghe_ngoi', function (Blueprint $table) {
            $table->bigIncrements('GheID');
            $table->unsignedBigInteger('PhongID');
            $table->string('HangGhe', 10);
            $table->integer('SoGhe');
            $table->string('MaGhe', 20)->nullable();
            $table->string('LoaiGhe', 50)->default('Thuong');
            $table->timestamps();

            $table->foreign('PhongID')->references('PhongID')->on('phong_chieu')->onDelete('cascade');
        });

        // 9. Bảng Lịch Chiếu
        Schema::create('lich_chieu', function (Blueprint $table) {
            $table->bigIncrements('LichChieuID');
            $table->string('MaLichChieu', 20)->nullable();
            $table->unsignedBigInteger('PhimID');
            $table->unsignedBigInteger('PhongID');
            $table->dateTime('ThoiGianBatDau');
            $table->string('DinhDang', 20)->default('2D');
            $table->string('TrangThai', 50)->default('Hoat Dong');
            $table->timestamps();

            $table->foreign('PhimID')->references('PhimID')->on('phim')->onDelete('cascade');
            $table->foreign('PhongID')->references('PhongID')->on('phong_chieu')->onDelete('cascade');
        });

        // 10. Bảng Khóa Ghế Tạm Thời (chống xung đột đồng thời)
        Schema::create('khoa_ghe_tam_thoi', function (Blueprint $table) {
            $table->bigIncrements('KhoaID');
            $table->unsignedBigInteger('LichChieuID');
            $table->unsignedBigInteger('GheID');
            $table->unsignedBigInteger('KhachHangID')->nullable();
            $table->dateTime('ThoiGianKhoa')->nullable();
            $table->dateTime('ThoiGianHetHan')->nullable();
            $table->timestamps();

            $table->foreign('LichChieuID')->references('LichChieuID')->on('lich_chieu')->onDelete('cascade');
            $table->foreign('GheID')->references('GheID')->on('ghe_ngoi')->onDelete('cascade');
        });

        // 11. Bảng Đơn Đặt Vé
        Schema::create('don_dat_ve', function (Blueprint $table) {
            $table->bigIncrements('DonDatVeID');
            $table->string('MaDatVe', 20)->nullable();
            $table->unsignedBigInteger('KhachHangID')->nullable();
            $table->decimal('TongTienDonHang', 10, 2)->nullable();
            $table->string('TrangThaiDonHang', 50)->default('Da Tao');
            $table->dateTime('ThoiGianDat')->nullable();
            $table->timestamps();

            $table->foreign('KhachHangID')->references('KhachHangID')->on('khach_hang')->onDelete('set null');
        });

        // 12. Bảng Chi Tiết Vé
        Schema::create('chi_tiet_ve', function (Blueprint $table) {
            $table->bigIncrements('ChiTietVeID');
            $table->unsignedBigInteger('DonDatVeID');
            $table->unsignedBigInteger('LichChieuID');
            $table->unsignedBigInteger('GheID');
            $table->string('LoaiGhe', 50);
            $table->string('LoaiVe', 50)->nullable();
            $table->decimal('GiaVe', 10, 2)->nullable();
            $table->tinyInteger('TrangThaiSuDung')->default(0)->comment('0: Chưa dùng, 1: Đã check-in');
            $table->timestamps();

            $table->foreign('DonDatVeID')->references('DonDatVeID')->on('don_dat_ve')->onDelete('cascade');
            $table->foreign('LichChieuID')->references('LichChieuID')->on('lich_chieu')->onDelete('cascade');
            $table->foreign('GheID')->references('GheID')->on('ghe_ngoi')->onDelete('cascade');
        });

        // 13. Bảng Voucher Khuyến Mãi
        Schema::create('voucher', function (Blueprint $table) {
            $table->bigIncrements('VoucherID');
            $table->string('Code', 50)->unique();
            $table->decimal('DiscountAmount', 10, 2)->default(0);
            $table->date('HanSuDung')->nullable();
            $table->boolean('IsActive')->default(true);
            $table->timestamps();
        });

        // 14. Bảng Nhật Ký Hoạt Động
        Schema::create('nhatkyhoatdong', function (Blueprint $table) {
            $table->bigIncrements('LogID');
            $table->string('MaHanhDong', 100)->nullable();
            $table->text('MoTa')->nullable();
            $table->string('TrangThaiThucThi', 50)->nullable();
            $table->string('Controller', 100)->nullable();
            $table->string('Action', 100)->nullable();
            $table->dateTime('ThoiGian')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nhatkyhoatdong');
        Schema::dropIfExists('voucher');
        Schema::dropIfExists('chi_tiet_ve');
        Schema::dropIfExists('don_dat_ve');
        Schema::dropIfExists('khoa_ghe_tam_thoi');
        Schema::dropIfExists('lich_chieu');
        Schema::dropIfExists('ghe_ngoi');
        Schema::dropIfExists('phong_chieu');
        Schema::dropIfExists('rap_chieu');
        Schema::dropIfExists('khach_hang');
        Schema::dropIfExists('nguoidung');
        Schema::dropIfExists('nhomnguoidung');
        Schema::dropIfExists('phim');
        Schema::dropIfExists('theloai');
    }
};
