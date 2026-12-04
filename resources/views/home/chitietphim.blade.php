@extends('layouts.app')

@section('title', $phim->TenPhim)

@section('styles')
<style>
    .detail-card {
        background-color: #101438;
        border: 1px solid #1a2050;
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 40px;
    }
    .poster-detail {
        width: 100%;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.7);
        border: 1px solid rgba(255,255,255,0.1);
    }
    .meta-item {
        margin-bottom: 12px;
        color: #d0d3ff;
    }
    .meta-item strong {
        color: #ffeb00;
        min-width: 140px;
        display: inline-block;
    }
    .showtime-pill {
        display: inline-block;
        background: #1b2158;
        border: 1px solid #ffeb00;
        color: #fff;
        padding: 8px 16px;
        border-radius: 6px;
        margin: 5px;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
    }
    .showtime-pill:hover {
        background: #ffeb00;
        color: #000;
        text-decoration: none;
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
    <div class="mb-3">
        <a href="{{ route('home.phimdangchieu') }}" class="text-warning">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại danh sách phim
        </a>
    </div>

    <div class="detail-card">
        <div class="row">
            <div class="col-md-4 text-center mb-4 mb-md-0">
                <img src="{{ $phim->poster_url }}" alt="{{ $phim->TenPhim }}" class="poster-detail">
                <a href="{{ route('datve.chonsuat', $phim->PhimID) }}" class="btn btn-warning btn-block font-weight-bold py-2 mt-4" style="border-radius: 25px;">
                    <i class="fas fa-ticket-alt mr-2"></i> MUA VÉ NGAY
                </a>
            </div>

            <div class="col-md-8 pl-md-4">
                <div class="d-flex align-items-center mb-2">
                    <span class="badge badge-danger mr-2 px-2 py-1">{{ $phim->PhanLoaiDoTuoi ?: '18+' }}</span>
                    <span class="badge badge-info px-2 py-1">{{ $phim->theLoai->TenTheLoai ?? 'Phim' }}</span>
                </div>
                <h1 class="h2 font-weight-bold text-white mb-3">{{ $phim->TenPhim }}</h1>

                <div class="meta-item">
                    <strong>Đạo diễn:</strong> {{ $phim->DaoDien ?: 'Đang cập nhật' }}
                </div>
                <div class="meta-item">
                    <strong>Thời lượng:</strong> {{ $phim->ThoiLuong ?: 120 }} phút
                </div>
                <div class="meta-item">
                    <strong>Khởi chiếu:</strong> {{ $phim->NgayKhoiChieu ? date('d/m/Y', strtotime($phim->NgayKhoiChieu)) : 'Đang chiếu' }}
                </div>
                <div class="meta-item">
                    <strong>Định dạng:</strong> 2D Digital, 3D Digital
                </div>
                <div class="meta-item">
                    <strong>Ngôn ngữ:</strong> Phụ đề Tiếng Việt
                </div>

                <hr style="border-color: rgba(255,255,255,0.1);" class="my-4">

                <h5 class="text-warning font-weight-bold mb-2">Nội Dung Phim</h5>
                <p style="color: #cbd0f7; line-height: 1.8;">
                    {{ $phim->MoTa ?: 'Bộ phim mang đến những cung bậc cảm xúc thăng hoa, cùng những màn trình diễn đỉnh cao từ các diễn viên tài năng.' }}
                </p>
            </div>
        </div>
    </div>

    <!-- CÁC SUẤT CHIẾU GẦN NHẤT -->
    <div class="detail-card">
        <h4 class="text-white font-weight-bold mb-4">
            <i class="fas fa-calendar-alt text-warning mr-2"></i> Lịch Chiếu Sắp Diễn Ra
        </h4>

        @if($lichChieus->isEmpty())
            <p class="text-muted">Hiện chưa có suất chiếu nào sắp tới. Quý khách vui lòng chọn ngày khác.</p>
        @else
            <div class="table-responsive">
                <table class="table table-dark table-hover" style="background: transparent;">
                    <thead>
                        <tr style="border-bottom: 2px solid #232a68;">
                            <th>Thời gian chiếu</th>
                            <th>Rạp chiếu</th>
                            <th>Phòng</th>
                            <th>Định dạng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lichChieus->take(10) as $lc)
                            <tr>
                                <td class="text-warning font-weight-bold align-middle">
                                    <i class="far fa-clock mr-1"></i> {{ $lc->ThoiGianBatDau->format('H:i') }} - {{ $lc->ThoiGianBatDau->format('d/m/Y') }}
                                </td>
                                <td class="align-middle">
                                    <strong>{{ $lc->phongChieu->rapChieu->TenRap ?? 'Rạp MOVANA' }}</strong>
                                    <div class="small text-muted">{{ $lc->phongChieu->rapChieu->DiaChi ?? '' }}</div>
                                </td>
                                <td class="align-middle">{{ $lc->phongChieu->TenPhong ?? 'Phòng 1' }}</td>
                                <td class="align-middle"><span class="badge badge-secondary">{{ $lc->DinhDang }}</span></td>
                                <td class="align-middle">
                                    <a href="{{ route('datve.chonsuat', $phim->PhimID) }}" class="btn btn-sm btn-warning font-weight-bold">
                                        Chọn ghế
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
