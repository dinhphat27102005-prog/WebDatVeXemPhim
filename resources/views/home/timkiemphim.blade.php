@extends('layouts.app')

@section('title', 'Tìm Kiếm Phim: ' . $keyword)

@section('content')
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('home.phimdangchieu') }}" class="text-warning mb-2 d-inline-block">
                <i class="fas fa-arrow-left mr-1"></i> Trang chủ
            </a>
            <h2 class="h3 font-weight-bold text-white">
                <i class="fas fa-search text-warning mr-2"></i> Kết Quả Tìm Kiếm: "{{ $keyword }}"
            </h2>
        </div>
        <span class="badge badge-warning px-3 py-2 font-weight-bold">{{ $dsPhim->total() }} kết quả</span>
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
                <i class="fas fa-search fa-3x mb-3"></i>
                <p>Không tìm thấy bộ phim nào phù hợp với từ khóa "{{ $keyword }}".</p>
                <a href="{{ route('home.phimdangchieu') }}" class="btn btn-warning mt-2">Xem danh sách phim đang chiếu</a>
            </div>
        @endforelse
    </div>

    {{-- Phân trang tìm kiếm --}}
    @if($dsPhim->hasPages())
    <div class="d-flex justify-content-center mt-4 mb-3">
        <nav aria-label="Phân trang kết quả tìm kiếm">
            <ul class="pagination pagination-sm">
                @if($dsPhim->onFirstPage())
                    <li class="page-item disabled"><span class="page-link" style="background:#101438;border-color:#28306e;color:#6c757d;">&laquo; Trước</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $dsPhim->previousPageUrl() }}" style="background:#101438;border-color:#28306e;color:#ffc107;">&laquo; Trước</a></li>
                @endif

                @for($i = 1; $i <= $dsPhim->lastPage(); $i++)
                    <li class="page-item {{ $dsPhim->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ $dsPhim->url($i) }}"
                           style="{{ $dsPhim->currentPage() == $i ? 'background:#ffc107;border-color:#ffc107;color:#000;font-weight:bold;' : 'background:#101438;border-color:#28306e;color:#fff;' }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                @if($dsPhim->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $dsPhim->nextPageUrl() }}" style="background:#101438;border-color:#28306e;color:#ffc107;">Sau &raquo;</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link" style="background:#101438;border-color:#28306e;color:#6c757d;">Sau &raquo;</span></li>
                @endif
            </ul>
        </nav>
        <div class="ml-3 text-muted small align-self-center">
            Trang {{ $dsPhim->currentPage() }}/{{ $dsPhim->lastPage() }}
        </div>
    </div>
    @endif

@endsection
