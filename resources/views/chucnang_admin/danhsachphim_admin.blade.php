@extends('layouts.app')

@section('title', 'Quản Lý Danh Sách Phim')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <a href="{{ route('admin.quanly') }}" class="text-warning mb-2 d-inline-block">
                <i class="fas fa-arrow-left mr-1"></i> Bảng điều khiển Admin
            </a>
            <h1 class="h3 font-weight-bold text-white mb-0">
                <i class="fas fa-film text-warning mr-2"></i> QUẢN LÝ DANH SÁCH PHIM ({{ $dsphim->total() }})
            </h1>
        </div>
        <div>
            <a href="{{ route('admin.themphim') }}" class="btn btn-warning font-weight-bold">
                <i class="fas fa-plus-circle mr-1"></i> THÊM PHIM MỚI
            </a>
            <a href="{{ route('admin.themlichchieu') }}" class="btn btn-outline-info font-weight-bold ml-2">
                <i class="fas fa-calendar-plus mr-1"></i> Thêm Lịch Chiếu
            </a>
        </div>
    </div>

    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050;">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0" style="background:transparent;">
                <thead>
                    <tr style="border-bottom: 2px solid #28306e;" class="text-muted small text-uppercase">
                        <th>Poster</th>
                        <th>Tên Phim</th>
                        <th>Thể Loại</th>
                        <th>Thời Lượng</th>
                        <th>Khởi Chiếu</th>
                        <th>Độ Tuổi</th>
                        <th>Trạng Thái</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dsphim as $p)
                        <tr>
                            <td class="align-middle" style="width: 70px;">
                                <img src="{{ $p->poster_url }}" alt="{{ $p->TenPhim }}" class="rounded shadow" style="width: 50px; height: 70px; object-fit: cover;">
                            </td>
                            <td class="align-middle">
                                <strong class="text-white">{{ $p->TenPhim }}</strong>
                                <div class="small text-muted">{{ $p->MaPhim }} | ĐD: {{ $p->DaoDien ?: 'Chưa cập nhật' }}</div>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-info">{{ $p->theLoai->TenTheLoai ?? 'Tổng hợp' }}</span>
                            </td>
                            <td class="align-middle">{{ $p->ThoiLuong ?: 120 }}p</td>
                            <td class="align-middle small">{{ $p->NgayKhoiChieu ? date('d/m/Y', strtotime($p->NgayKhoiChieu)) : '-' }}</td>
                            <td class="align-middle">
                                <span class="badge badge-danger">{{ $p->PhanLoaiDoTuoi ?: '18+' }}</span>
                            </td>
                            <td class="align-middle">
                                @if($p->TrangThai === 'Dang Chieu')
                                    <span class="badge badge-success px-2 py-1">Đang chiếu</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">Ngừng chiếu</span>
                                @endif
                            </td>
                            <td class="align-middle text-center" style="white-space: nowrap;">
                                <a href="{{ route('admin.themlichchieu', ['phimId' => $p->PhimID]) }}" class="btn btn-sm btn-outline-info mr-1" title="Xếp lịch chiếu">
                                    <i class="fas fa-calendar-plus"></i>
                                </a>
                                <a href="{{ route('admin.edit', $p->PhimID) }}" class="btn btn-sm btn-outline-warning mr-1" title="Chỉnh sửa phim">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.xoa', $p->PhimID) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn đổi trạng thái phim này?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Đổi trạng thái chiếu">
                                        <i class="fas fa-power-off"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Phân trang --}}
    @if($dsphim->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Phân trang danh sách phim">
            <ul class="pagination pagination-sm">
                {{-- Trang trước --}}
                @if($dsphim->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link" style="background:#101438;border-color:#28306e;color:#6c757d;">&laquo; Trước</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $dsphim->previousPageUrl() }}" style="background:#101438;border-color:#28306e;color:#ffc107;">&laquo; Trước</a>
                    </li>
                @endif

                {{-- Số trang --}}
                @for($i = 1; $i <= $dsphim->lastPage(); $i++)
                    <li class="page-item {{ $dsphim->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ $dsphim->url($i) }}"
                            style="{{ $dsphim->currentPage() == $i ? 'background:#ffc107;border-color:#ffc107;color:#000;font-weight:bold;' : 'background:#101438;border-color:#28306e;color:#fff;' }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                {{-- Trang sau --}}
                @if($dsphim->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $dsphim->nextPageUrl() }}" style="background:#101438;border-color:#28306e;color:#ffc107;">Sau &raquo;</a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link" style="background:#101438;border-color:#28306e;color:#6c757d;">Sau &raquo;</span>
                    </li>
                @endif
            </ul>
        </nav>
        <div class="ml-3 text-muted small align-self-center">
            Trang {{ $dsphim->currentPage() }}/{{ $dsphim->lastPage() }} &mdash; Tổng {{ $dsphim->total() }} phim
        </div>
    </div>
    @endif

@endsection
