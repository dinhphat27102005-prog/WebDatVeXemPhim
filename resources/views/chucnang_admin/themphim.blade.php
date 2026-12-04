@extends('layouts.app')

@section('title', 'Thêm Phim Mới')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.danhsachphim') }}" class="text-warning">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại danh sách phim
        </a>
    </div>

    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050; max-width: 800px; margin: 0 auto;">
        <h2 class="h4 font-weight-bold text-white mb-4 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
            <i class="fas fa-plus-circle text-warning mr-2"></i> THÊM BỘ PHIM MỚI
        </h2>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.themphim.post') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Tên phim <span class="text-danger">*</span></label>
                <input type="text" name="TenPhim" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" placeholder="Ví dụ: Avatar 3..." value="{{ old('TenPhim') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Thể loại</label>
                    <select name="MaTheLoai" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">
                        @foreach($theLoais as $tl)
                            <option value="{{ $tl->MaTheLoai }}" {{ old('MaTheLoai') == $tl->MaTheLoai ? 'selected' : '' }}>
                                {{ $tl->TenTheLoai }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Thời lượng (phút)</label>
                    <input type="number" name="ThoiLuong" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('ThoiLuong', 120) }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Đạo diễn</label>
                    <input type="text" name="DaoDien" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('DaoDien') }}" placeholder="Ví dụ: Christopher Nolan">
                </div>

                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Phân loại độ tuổi</label>
                    <select name="PhanLoaiDoTuoi" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">
                        <option value="P" {{ old('PhanLoaiDoTuoi') == 'P' ? 'selected' : '' }}>P - Phổ biến mọi lứa tuổi</option>
                        <option value="13+" {{ old('PhanLoaiDoTuoi') == '13+' ? 'selected' : '' }}>13+ (Khán giả từ 13 tuổi trở lên)</option>
                        <option value="16+" {{ old('PhanLoaiDoTuoi') == '16+' ? 'selected' : '' }}>16+ (Khán giả từ 16 tuổi trở lên)</option>
                        <option value="18+" {{ old('PhanLoaiDoTuoi', '18+') == '18+' ? 'selected' : '' }}>18+ (Dành cho người từ 18 tuổi)</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Ngày khởi chiếu</label>
                    <input type="date" name="NgayKhoiChieu" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('NgayKhoiChieu', date('Y-m-d')) }}">
                </div>

                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Trạng thái chiếu</label>
                    <select name="TrangThai" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">
                        <option value="Dang Chieu" {{ old('TrangThai') == 'Dang Chieu' ? 'selected' : '' }}>Đang Chiếu</option>
                        <option value="Ngung Chieu" {{ old('TrangThai') == 'Ngung Chieu' ? 'selected' : '' }}>Ngừng Chiếu</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Hình ảnh Poster phim</label>
                <input type="file" name="fileUpload" class="form-control-file text-muted" accept="image/*">
                <small class="form-text text-muted">Nếu không tải ảnh, hệ thống sẽ sử dụng poster mặc định.</small>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Nội dung tóm tắt phim</label>
                <textarea name="MoTa" rows="4" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" placeholder="Tóm tắt nội dung bộ phim...">{{ old('MoTa') }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning px-4 py-2 font-weight-bold mt-3">
                <i class="fas fa-save mr-1"></i> LƯU PHIM MỚI
            </button>
        </form>
    </div>
@endsection
