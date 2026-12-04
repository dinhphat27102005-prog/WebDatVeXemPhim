@extends('layouts.app')

@section('title', 'Phim Đang Chiếu')

@section('styles')
<style>
    .banner-carousel {
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
    }
    .carousel-item img {
        height: 420px;
        width: 100%;
        object-fit: cover;
    }
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        border-left: 4px solid #ffeb00;
        padding-left: 12px;
    }
    .section-title {
        font-size: 1.4rem;
        font-weight: 800;
        text-transform: uppercase;
        color: #fff;
        margin: 0;
        letter-spacing: 0.5px;
    }
    .genre-filter-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.08);
        color: #d0d3ff;
        padding: 6px 14px;
        border-radius: 20px;
        margin: 0 4px 10px;
        font-size: 0.85rem;
        text-decoration: none;
        transition: 0.2s;
    }
    .genre-filter-badge:hover, .genre-filter-badge.active {
        background: #ffeb00;
        color: #000;
        font-weight: 600;
        text-decoration: none;
    }
</style>
@endsection

@section('content')
    <!-- HERO BANNER CAROUSEL -->
    <div id="heroCarousel" class="carousel slide banner-carousel" data-ride="carousel" data-interval="4000">
        <ol class="carousel-indicators">
            <li data-target="#heroCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#heroCarousel" data-slide-to="1"></li>
            <li data-target="#heroCarousel" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('Images/banner1.png') }}" class="d-block w-100" alt="Banner 1" onerror="this.src='{{ asset('Images/banner1.png') }}'">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('Images/banner2.png') }}" class="d-block w-100" alt="Banner 2" onerror="this.src='{{ asset('Images/banner2.png') }}'">
            </div>
            <div class="carousel-item">
                <img src="{{ asset('Images/banner3.png') }}" class="d-block w-100" alt="Banner 3" onerror="this.src='{{ asset('Images/banner3.png') }}'">
            </div>
        </div>
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </a>
        <a class="carousel-control-next" href="#heroCarousel" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </a>
    </div>

    <!-- GỢI Ý PHIM THỊNH HÀNH -->
    <div class="section-header">
        <h2 class="section-title"><i class="fas fa-fire text-danger mr-2"></i> Phim Nổi Bật Trong Tuần</h2>
        <a href="{{ route('neo4j.index') }}" class="btn btn-sm btn-outline-warning">
            <i class="fas fa-magic mr-1"></i> Xem Gợi Ý AI
        </a>
    </div>

    <div class="row mb-5">
        @foreach($topPhim as $tp)
            <div class="col-lg-3 col-md-6 col-6 mb-4">
                <div class="movie-card">
                    <div class="movie-poster-wrap">
                        <span class="movie-age-badge">{{ $tp->PhanLoaiDoTuoi ?: 'P' }}</span>
                        <a href="{{ route('home.chitietphim', $tp->PhimID) }}">
                            <img src="{{ $tp->poster_url }}" alt="{{ $tp->TenPhim }}">
                        </a>
                    </div>
                    <div class="movie-body">
                        <div>
                            <div class="movie-meta">
                                <i class="fas fa-tags mr-1 text-warning"></i> {{ $tp->theLoai->TenTheLoai ?? 'Tổng hợp' }}
                                <span class="mx-1">•</span>
                                <i class="far fa-clock mr-1"></i> {{ $tp->ThoiLuong ?? 120 }}p
                            </div>
                            <a href="{{ route('home.chitietphim', $tp->PhimID) }}" class="movie-title text-decoration-none">
                                {{ $tp->TenPhim }}
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="{{ route('home.chitietphim', $tp->PhimID) }}" class="text-muted small">Chi tiết <i class="fas fa-arrow-right"></i></a>
                            <a href="{{ route('datve.chonsuat', $tp->PhimID) }}" class="btn-book">
                                <i class="fas fa-ticket-alt mr-1"></i> ĐẶT VÉ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- THỂ LOẠI NHANH -->
    <div class="mb-4">
        <a href="{{ route('home.phimdangchieu') }}" class="genre-filter-badge active">Tất cả</a>
        @foreach($theLoais as $tl)
            <a href="{{ route('home.phimtheotheloai', $tl->MaTheLoai) }}" class="genre-filter-badge">
                {{ $tl->TenTheLoai }}
            </a>
        @endforeach
    </div>

    <div class="section-header">
        <h2 class="section-title"><i class="fas fa-film text-warning mr-2"></i> Danh Sách Phim Đang Chiếu ({{ $dsphim->total() }})</h2>
    </div>

    <div class="row">
        @forelse($dsphim as $p)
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
                                <i class="fas fa-tags mr-1 text-warning"></i> {{ $p->theLoai->TenTheLoai ?? 'Phim hay' }}
                                <span class="mx-1">•</span>
                                <i class="far fa-clock mr-1"></i> {{ $p->ThoiLuong ?? 120 }} phút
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
                <p>Hiện chưa có phim nào đang chiếu.</p>
            </div>
        @endforelse
    </div>

    {{-- PHÂN TRANG --}}
    @if($dsphim->hasPages())
    <div class="d-flex justify-content-center mt-4 mb-3">
        <style>
            .pagination .page-item .page-link {
                background-color: #101438;
                border-color: #1a2050;
                color: #d0d3ff;
                font-weight: 600;
                margin: 0 3px;
                border-radius: 6px !important;
                transition: 0.2s;
            }
            .pagination .page-item.active .page-link {
                background-color: #ffeb00;
                border-color: #ffeb00;
                color: #000;
            }
            .pagination .page-item .page-link:hover {
                background-color: #ffeb00;
                border-color: #ffeb00;
                color: #000;
            }
            .pagination .page-item.disabled .page-link {
                background-color: #0a0d28;
                color: #555;
            }
        </style>
        {{ $dsphim->links() }}
    </div>
    @endif
@endsection
