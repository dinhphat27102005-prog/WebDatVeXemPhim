@extends('layouts.app')

@section('title', 'Phim Tại: ' . $rap->TenRap)

@section('content')
    <div class="mb-4">
        <a href="{{ route('home.phimdangchieu') }}" class="text-warning mb-2 d-inline-block">
            <i class="fas fa-arrow-left mr-1"></i> Trang chủ
        </a>
        <div class="p-4 rounded mb-4" style="background-color: #101438; border: 1px solid #1a2050;">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2 class="h3 font-weight-bold text-white mb-1">
                        <i class="fas fa-map-marker-alt text-warning mr-2"></i> {{ $rap->TenRap }}
                    </h2>
                    <p class="text-muted mb-0">
                        <i class="fas fa-location-arrow mr-1"></i> {{ $rap->DiaChi }} | <i class="fas fa-city mr-1"></i> {{ $rap->ThanhPho }} | <i class="fas fa-phone mr-1"></i> {{ $rap->SoDienThoai ?: '1900 1234' }}
                    </p>
                </div>
                <span class="badge badge-warning px-3 py-2 font-weight-bold mt-2 mt-md-0">{{ $dsPhim->count() }} phim đang chiếu</span>
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($dsPhim as $p)
            <div class="col-lg-3 col-md-4 col-6 mb-4">
                <div class="movie-card">
                    <div class="movie-poster-wrap">
                        <span class="movie-age-badge">{{ $p->PhanLoaiDoTuoi ?: 'P' }}</span>
                        <a href="{{ route('home.chitietphim', $p->PhimID) }}">
                            <img src="{{ $p->poster_url }}" alt="{{ $p->TenPhim }}">
                        </a>
                    </div>
                    <div class="movie-body">
                        <div>
                            <div class="movie-meta">
                                <i class="fas fa-tags mr-1 text-warning"></i> {{ $p->theLoai->TenTheLoai ?? 'Phim' }}
                                <span class="mx-1">•</span>
                                <i class="far fa-clock mr-1"></i> {{ $p->ThoiLuong ?? 120 }}p
                            </div>
                            <a href="{{ route('home.chitietphim', $p->PhimID) }}" class="movie-title text-decoration-none">
                                {{ $p->TenPhim }}
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('home.chitietphim', $p->PhimID) }}" class="text-muted small">Chi tiết</a>
                            <a href="{{ route('datve.chonsuat', $p->PhimID) }}" class="btn-book">
                                <i class="fas fa-ticket-alt mr-1"></i> ĐẶT VÉ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center text-muted">
                <i class="fas fa-film fa-3x mb-3"></i>
                <p>Hiện chưa có phim nào chiếu tại cụm rạp này.</p>
                <a href="{{ route('home.phimdangchieu') }}" class="btn btn-warning mt-2">Xem tất cả phim</a>
            </div>
        @endforelse
    </div>
@endsection
