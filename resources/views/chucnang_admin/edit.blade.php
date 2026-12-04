@extends('layouts.app')

@section('title', 'Chỉnh Sửa Phim: ' . $phim->TenPhim)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.danhsachphim') }}" class="text-warning">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại danh sách phim
        </a>
    </div>

    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050; max-width: 800px; margin: 0 auto;">
        <h2 class="h4 font-weight-bold text-white mb-4 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
            <i class="fas fa-edit text-warning mr-2"></i> CHỈNH SỬA THÔNG TIN PHIM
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

        <form action="{{ route('admin.edit.post', $phim->PhimID) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row mb-3">
                <div class="col-md-3 text-center">
                    <img src="{{ $phim->poster_url }}" alt="{{ $phim->TenPhim }}" class="img-fluid rounded shadow mb-2" style="max-height: 150px;">
                    <div class="small text-muted">Poster hiện tại</div>
                </div>

                <div class="col-md-9">
                    <div class="form-group">
                        <label class="text-muted small font-weight-bold">Tên phim <span class="text-danger">*</span></label>
                        <input type="text" name="TenPhim" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('TenPhim', $phim->TenPhim) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="text-muted small font-weight-bold">Thay đổi Poster (Chọn tệp mới nếu muốn thay đổi)</label>
                        <input type="file" name="PosterFile" class="form-control-file text-muted" accept="image/*">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Thể loại</label>
                    <select name="MaTheLoai" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">
                        @foreach($theLoais as $tl)
                            <option value="{{ $tl->MaTheLoai }}" {{ old('MaTheLoai', $phim->MaTheLoai) == $tl->MaTheLoai ? 'selected' : '' }}>
                                {{ $tl->TenTheLoai }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Thời lượng (phút)</label>
                    <input type="number" name="ThoiLuong" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('ThoiLuong', $phim->ThoiLuong) }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Đạo diễn</label>
                    <input type="text" name="DaoDien" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('DaoDien', $phim->DaoDien) }}">
                </div>

                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Phân loại độ tuổi</label>
                    <select name="PhanLoaiDoTuoi" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">
                        <option value="P" {{ old('PhanLoaiDoTuoi', $phim->PhanLoaiDoTuoi) == 'P' ? 'selected' : '' }}>P - Mọi lứa tuổi</option>
                        <option value="13+" {{ old('PhanLoaiDoTuoi', $phim->PhanLoaiDoTuoi) == '13+' ? 'selected' : '' }}>13+</option>
                        <option value="16+" {{ old('PhanLoaiDoTuoi', $phim->PhanLoaiDoTuoi) == '16+' ? 'selected' : '' }}>16+</option>
                        <option value="18+" {{ old('PhanLoaiDoTuoi', $phim->PhanLoaiDoTuoi) == '18+' ? 'selected' : '' }}>18+</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Ngày khởi chiếu</label>
                    <input type="date" name="NgayKhoiChieu" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ old('NgayKhoiChieu', $phim->NgayKhoiChieu ? date('Y-m-d', strtotime($phim->NgayKhoiChieu)) : '') }}">
                </div>

                <div class="col-md-6 form-group">
                    <label class="text-muted small font-weight-bold">Trạng thái chiếu</label>
                    <select name="TrangThai" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">
                        <option value="Dang Chieu" {{ old('TrangThai', $phim->TrangThai) == 'Dang Chieu' ? 'selected' : '' }}>Đang Chiếu</option>
                        <option value="Ngung Chieu" {{ old('TrangThai', $phim->TrangThai) == 'Ngung Chieu' ? 'selected' : '' }}>Ngừng Chiếu</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="text-muted small font-weight-bold">Mô tả tóm tắt</label>
                <textarea name="MoTa" rows="4" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">{{ old('MoTa', $phim->MoTa) }}</textarea>
            </div>

            <button type="submit" class="btn btn-warning px-4 py-2 font-weight-bold mt-2">
                <i class="fas fa-save mr-1"></i> CẬP NHẬT THAY ĐỔI
            </button>
        </form>
    </div>
@endsection
