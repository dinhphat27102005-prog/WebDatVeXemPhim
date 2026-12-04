# HƯỚNG DẪN CHẠY DỰ ÁN MOVANA CINEMA TRÊN LARAGON (PHP & MYSQL)

Dự án Website Đặt Vé Xem Phim Trực Tuyến (**MOVANA Cinema**) đã được chuyển đổi hoàn toàn từ **ASP.NET MVC (C# & SQL Server)** sang **PHP (Laravel 11 & MySQL)** và đã được cài đặt sẵn sàng trên **Laragon (`D:\laragon`)**.

---

## 1. CẤU TRÚC VỊ TRÍ DỰ ÁN
* **Thư mục chạy trực tiếp trên Laragon:**
  `D:\laragon\www\webdatvexemphim`
* **Bản sao lưu trong thư mục đồ án:**
  `d:\Du_Lieu\LTMNM\WEBDATVEXEMPHIM_LTMNM-main\webdatvexemphim`
* **File Database MySQL đã xuất sẵn:**
  `d:\Du_Lieu\LTMNM\WEBDATVEXEMPHIM_LTMNM-main\ltw_datvexemphim_mysql.sql`

---

## 2. THÔNG TIN DATABASE MYSQL ĐÃ CÀI ĐẶT
* **Hệ quản trị CSDL:** MySQL 8.4 (Laragon)
* **Host / Port:** `127.0.0.1` / `3306`
* **Tên Database:** `ltw_datvexemphim`
* **Username:** `root`
* **Password:** *(để trống)*
* **Toàn bộ 15 bảng:** `phim`, `the_loai`, `rap_chieu`, `phong_chieu`, `ghe_ngoi`, `lich_chieu`, `tien_ve`, `don_dat_ve`, `chi_tiet_ve`, `khach_hang`, `nguoi_dung`, `nhom_nguoi_dung`, `khoa_ghe_tam_thoi`, `voucher`, `nhat_ky_hoat_dong`.
* **Dữ liệu mẫu:** 41 phim đang chiếu, 8 cụm rạp, 18 phòng chiếu, 576 ghế ngồi (chia theo hàng A-D, ghế 1-8 với đủ loại thường/VIP/đôi), 574 suất chiếu theo thời gian thực.

---

## 3. CÁCH KHỞI ĐỘNG VÀ TRUY CẬP WEBSITE

### Cách 1: Chạy qua Laragon Apache (Khuyên dùng)
1. Mở phần mềm **Laragon** trên máy tính (`D:\laragon\laragon.exe`).
2. Nhấn nút **"Start All"** để khởi động đồng thời Apache và MySQL.
3. Mở trình duyệt Web và truy cập một trong hai địa chỉ:
   - **`http://webdatvexemphim.test`**
   - hoặc **`http://localhost/webdatvexemphim/public`**

### Cách 2: Chạy qua lệnh Artisan Serve (Terminal / CMD)
Mở PowerShell hoặc Command Prompt tại thư mục dự án và chạy:
```powershell
cd D:\laragon\www\webdatvexemphim
php artisan serve
```
Truy cập: **`http://127.0.0.1:8000`**

---

## 4. TÀI KHOẢN ĐĂNG NHẬP THỬ NGHIỆM ĐÃ TẠO SẴN

| Vai trò | Tên đăng nhập | Mật khẩu | Quyền hạn & Chức năng |
| :--- | :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `admin` | `admin123` | Quản lý phim (Thêm/Sửa/Xóa/Upload ảnh bìa), xếp lịch chiếu phòng rạp, quản lý phân quyền người dùng (Khách <-> Nhân viên), Báo cáo doanh thu & Top 5 phim |
| **Nhân viên (Staff)** | `staff_lan` | `staff123` | Hỗ trợ khách hàng, tra cứu thành viên, cộng điểm tích lũy thủ công |
| **Khách hàng 1** | `kh1_long` | `kh123` | Đặt vé, chọn ghế theo sơ đồ, nhập voucher, tích điểm/đổi điểm thưởng, nhận mã OTP thanh toán |
| **Khách hàng 2** | `kh2_hoa` | `kh123` | Tài khoản khách hàng thành viên |
| **Khách hàng 3** | `kh3_minh` | `kh123` | Tài khoản khách hàng thành viên |

---

## 5. CÁC TÍNH NĂNG ĐÃ CHUYỂN ĐỔI HOÀN CHỈNH

1. **Trang chủ & Khám phá phim:**
   - Danh sách phim đang chiếu, phân loại theo Thể loại, Rạp chiếu, Thành phố (TP.HCM, Hà Nội, Đà Nẵng, Bình Dương, Cần Thơ).
   - Trang chi tiết phim (trailer, diễn viên, đạo diễn, tóm tắt nội dung, đánh giá độ tuổi P/C13/C16/C18).
   - Tìm kiếm phim theo tên thời gian thực.

2. **Quy trình Đặt Vé & Chọn Ghế Chuẩn Cinema:**
   - **Bước 1:** Chọn ngày chiếu, thành phố, cụm rạp, suất chiếu.
   - **Bước 2:** Chọn số lượng vé theo loại (Người lớn, Học sinh/Sinh viên, Trẻ em).
   - **Bước 3:** Sơ đồ phòng chiếu tương tác trực quan (Màn hình chiếu, hàng A-D, ghế 1-8).
   - **Khóa ghế tạm thời (Locking):** Ghế được giữ tạm 3 phút để tránh tình trạng nhiều người đặt trùng cùng lúc.

3. **Thanh toán & Xác thực OTP an toàn:**
   - Phương thức thanh toán: Ví MoMo, VNPay, Thẻ ATM Nội địa, Thẻ tín dụng Visa/MasterCard.
   - Áp dụng Voucher giảm giá (mã giảm tiền trực tiếp).
   - Đổi điểm tích lũy thành viên (tối thiểu 20 điểm = giảm 20.000 VNĐ).
   - Gửi mã xác thực OTP qua Email (có hiển thị mã demo tức thì trên giao diện để chấm điểm/kiểm thử thuận tiện).
   - Check-in vé tại rạp bằng mã QR sau khi thanh toán thành công.

4. **Khu vực Quản trị (Admin Dashboard):**
   - CRUD Phim: Thêm mới, chỉnh sửa thông tin, upload poster vào thư mục `public/anhphim`.
   - Lập lịch chiếu mới: Chọn phim, phòng chiếu, giá vé, giờ bắt đầu & tự tính giờ kết thúc.
   - Quản trị tài khoản & Đổi vai trò người dùng.
   - Báo cáo thống kê doanh thu toàn hệ thống, doanh thu theo từng rạp và biểu đồ Top phim bán chạy nhất.

5. **Hệ thống Đồ thị Gợi ý Phim & Khuyến mãi:**
   - Module Gợi ý phim thông minh (Neo4j Graph Recommendation).
   - Kho Voucher & Ưu đãi thành viên.
   - Trung tâm Phản hồi & Tiếp nhận khiếu nại khách hàng.
