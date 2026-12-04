@extends('layouts.app')

@section('title', 'Hệ Thống Gợi Ý Phim Neo4j Graph - MOVANA Cinema')

@section('content')
<style>
    .neo4j-hero {
        background: linear-gradient(135deg, #090b24 0%, #171b4a 100%);
        border: 1px solid #232756;
        border-radius: 16px;
        padding: 30px;
        margin-bottom: 35px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    .graph-badge {
        background: linear-gradient(45deg, #00b4db, #0083b0);
        color: white;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 0.85rem;
        display: inline-block;
        font-weight: 600;
    }
    .rec-card {
        background: #121536;
        border: 1px solid #232756;
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .rec-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(255, 235, 0, 0.15);
        border-color: #ffeb00;
    }
    .poster-box {
        position: relative;
        height: 320px;
        overflow: hidden;
        background: #000;
    }
    .poster-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s;
    }
    .rec-card:hover .poster-box img {
        transform: scale(1.05);
    }
    .rank-circle {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(0,0,0,0.8);
        color: #ffeb00;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1rem;
        border: 2px solid #ffeb00;
        z-index: 2;
    }
    .score-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: rgba(0, 230, 118, 0.9);
        color: #000;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 700;
    }
</style>

<div class="container py-4">
    <!-- Header Hero Banner -->
    <div class="neo4j-hero text-center">
        <h1 class="font-weight-bold" style="color: #ffeb00; letter-spacing: 1px;">
            <i class="fas fa-project-diagram mr-2"></i> HỆ THỐNG GỢI Ý PHIM THÔNG MINH
        </h1>
        <p class="text-light mb-2" style="font-size: 1rem;">
            Mô hình phân tích đồ thị quan hệ dựa trên lịch sử đặt vé, thể loại yêu thích và tương tác người dùng
        </p>
        <span class="graph-badge">
            <i class="fas fa-network-wired mr-1"></i> Neo4j Knowledge Graph & Collaborative Filtering
        </span>
    </div>

    <!-- Section: Top Gợi Ý Hàng Đầu -->
    <div class="mb-5">
        <div class="d-flex align-items-center mb-4">
            <div style="width: 4px; height: 28px; background-color: #ffeb00; margin-right: 12px; border-radius: 2px;"></div>
            <h3 class="font-weight-bold text-white mb-0">
                <i class="fas fa-fire mr-2 text-warning"></i> Top Phim Đề Xuất Phù Hợp Nhất
            </h3>
        </div>

        <div class="row">
            @forelse($topRecommendations as $idx => $p)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rec-card">
                        <div class="poster-box">
                            <div class="rank-circle">#{{ $idx + 1 }}</div>
                            <img src="{{ asset('anhphim/' . $p->HinhAnh) }}" alt="{{ $p->TenPhim }}" 
                                 onerror="this.src='https://via.placeholder.com/300x420?text=MOVANA'" />
                            <div class="score-badge">
                                <i class="fas fa-star mr-1"></i> {{ $p->Score ?? 9.5 }}/10
                            </div>
                        </div>

                        <div class="p-3 d-flex flex-column justify-content-between flex-grow-1">
                            <div>
                                <h5 class="font-weight-bold text-white mb-2 text-truncate" title="{{ $p->TenPhim }}">
                                    {{ $p->TenPhim }}
                                </h5>

                                <div class="d-flex justify-content-between text-muted small mb-2">
                                    <span>
                                        <i class="fas fa-tags mr-1 text-warning"></i> {{ $p->theLoai->TenTheLoai ?? 'Phim' }}
                                    </span>
                                    <span>
                                        <i class="far fa-clock mr-1 text-warning"></i> {{ $p->ThoiLuong ?? 120 }} phút
                                    </span>
                                </div>

                                <div class="p-2 mb-3 rounded" style="background: rgba(255, 235, 0, 0.08); border: 1px solid rgba(255, 235, 0, 0.2); font-size: 0.82rem; color: #ffeb00;">
                                    <i class="fas fa-bolt mr-1"></i> {{ $p->BookingCount ?? 100 }} lượt đặt vé thành công gần đây
                                </div>
                            </div>

                            <a href="{{ route('home.chitietphim', $p->PhimID) }}" class="btn btn-warning btn-block font-weight-bold text-dark" style="border-radius: 20px;">
                                <i class="fas fa-ticket-alt mr-1"></i> Xem Chi Tiết & Đặt Vé
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-muted">
                    Hiện chưa có dữ liệu đề xuất.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Section: Gợi Ý Theo Thể Loại -->
    <div class="mb-4">
        <div class="d-flex align-items-center mb-4">
            <div style="width: 4px; height: 28px; background-color: #00e676; margin-right: 12px; border-radius: 2px;"></div>
            <h3 class="font-weight-bold text-white mb-0">
                <i class="fas fa-layer-group mr-2 text-success"></i> Khám Phá Theo Cụm Thể Loại (Clustering)
            </h3>
        </div>

        @foreach($genres as $genre)
            @if($genre->phims && $genre->phims->count() > 0)
                <div class="mb-4 p-3 rounded" style="background-color: #0c0e29; border: 1px solid #1c2152;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="text-warning font-weight-bold mb-0">
                            <i class="fas fa-film mr-2"></i> {{ $genre->TenTheLoai }}
                        </h5>
                        <a href="{{ route('home.phimtheotheloai', $genre->MaTheLoai) }}" class="btn btn-sm btn-outline-warning">
                            Xem tất cả ({{ $genre->phims->count() }}) <i class="fas fa-chevron-right ml-1"></i>
                        </a>
                    </div>

                    <div class="row">
                        @foreach($genre->phims as $gp)
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card h-100 shadow-sm" style="background-color: #121536; border: 1px solid #232756; border-radius: 8px; overflow: hidden;">
                                    <div style="height: 180px; overflow: hidden;">
                                        <img src="{{ asset('anhphim/' . $gp->HinhAnh) }}" alt="{{ $gp->TenPhim }}" class="w-100 h-100" style="object-fit: cover;"
                                             onerror="this.src='https://via.placeholder.com/200x260?text=MOVANA'" />
                                    </div>
                                    <div class="p-2 text-center">
                                        <small class="font-weight-bold text-white text-truncate d-block" title="{{ $gp->TenPhim }}">
                                            {{ $gp->TenPhim }}
                                        </small>
                                        <a href="{{ route('home.chitietphim', $gp->PhimID) }}" class="btn btn-sm btn-warning btn-block font-weight-bold text-dark mt-2" style="font-size: 0.75rem; border-radius: 15px;">
                                            Đặt vé
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</div>
@endsection
