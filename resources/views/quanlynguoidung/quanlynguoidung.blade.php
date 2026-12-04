@extends('layouts.app')

@section('title', 'Quản Lý Người Dùng & Phân Quyền')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.quanly') }}" class="text-warning mb-2 d-inline-block">
            <i class="fas fa-arrow-left mr-1"></i> Bảng điều khiển Admin
        </a>
        <h1 class="h3 font-weight-bold text-white mb-0">
            <i class="fas fa-users-cog text-warning mr-2"></i> QUẢN LÝ NGƯỜI DÙNG & PHÂN QUYỀN ({{ $users->total() }})
        </h1>
    </div>

    <!-- ROLE COUNTS -->
    <div class="row mb-4">
        @foreach($stats as $st)
            <div class="col-md-4 mb-3">
                <div class="p-3 rounded text-center" style="background:#101438; border: 1px solid #1e2661;">
                    <span class="text-muted small text-uppercase font-weight-bold">Nhóm: {{ $st->Name }}</span>
                    <div class="h3 font-weight-bold text-warning my-1">{{ $st->nguoi_dungs_count }}</div>
                    <small class="text-muted">Tài khoản trong hệ thống</small>
                </div>
            </div>
        @endforeach
    </div>

    <!-- SEARCH FILTER -->
    <div class="p-3 rounded mb-4" style="background-color: #101438; border: 1px solid #1a2050;">
        <form action="{{ route('admin.nguoidung') }}" method="GET" class="row align-items-center">
            <div class="col-md-9 mb-2 mb-md-0">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-right-0 text-muted" style="border-color:#28306e;">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                    <input type="text" name="searchKeyword" class="form-control border-left-0" 
                           placeholder="Tìm kiếm theo họ tên, username, số điện thoại, email..." 
                           value="{{ $searchKeyword }}" style="background:#171d4d; color:#fff; border-color:#28306e;">
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-warning btn-block font-weight-bold">
                    <i class="fas fa-search mr-1"></i> TÌM KIẾM
                </button>
            </div>
        </form>
    </div>

    <!-- USERS TABLE -->
    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050;">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0" style="background:transparent;">
                <thead>
                    <tr style="border-bottom: 2px solid #28306e;" class="text-muted small text-uppercase">
                        <th>ID</th>
                        <th>Họ Tên</th>
                        <th>Tên Đăng Nhập</th>
                        <th>Vai Trò (Nhóm)</th>
                        <th>Email</th>
                        <th>Số Điện Thoại</th>
                        <th>Điểm Thưởng</th>
                        <th class="text-center">Thao Tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                        <tr>
                            <td class="align-middle text-muted">#{{ $u->UserID }}</td>
                            <td class="align-middle font-weight-bold text-white">{{ $u->Name }}</td>
                            <td class="align-middle text-warning font-weight-bold">{{ $u->UserName }}</td>
                            <td class="align-middle">
                                @if($u->GroupID == 1)
                                    <span class="badge badge-danger px-2 py-1">Quản trị viên (Admin)</span>
                                @elseif($u->GroupID == 3)
                                    <span class="badge badge-info px-2 py-1">Nhân viên (Staff)</span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">Khách hàng (Customer)</span>
                                @endif
                            </td>
                            <td class="align-middle small">{{ $u->khachHang->Email ?? 'Chưa cập nhật' }}</td>
                            <td class="align-middle small">{{ $u->khachHang->SoDienThoai ?? 'Chưa cập nhật' }}</td>
                            <td class="align-middle">
                                <span class="badge badge-warning font-weight-bold">{{ number_format($u->khachHang->DiemThanhVien ?? 0) }} đ</span>
                            </td>
                            <td class="align-middle text-center" style="white-space:nowrap;">
                                @if($u->UserName !== 'admin' && $u->UserID != 1)
                                    <form action="{{ route('admin.nguoidung.doiquyen', $u->UserID) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn đổi quyền cho tài khoản này?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-warning mr-1" title="Chuyển quyền Customer <-> Staff">
                                            <i class="fas fa-exchange-alt mr-1"></i> Đổi quyền
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.nguoidung.xoa', $u->UserID) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa vĩnh viễn tài khoản này?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Xóa tài khoản">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small font-italic">Tài khoản gốc</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Phân trang --}}
    @if($users->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="Phân trang người dùng">
            <ul class="pagination pagination-sm">
                @if($users->onFirstPage())
                    <li class="page-item disabled"><span class="page-link" style="background:#101438;border-color:#28306e;color:#6c757d;">&laquo; Trước</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $users->previousPageUrl() }}" style="background:#101438;border-color:#28306e;color:#ffc107;">&laquo; Trước</a></li>
                @endif

                @for($i = 1; $i <= $users->lastPage(); $i++)
                    <li class="page-item {{ $users->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ $users->url($i) }}"
                           style="{{ $users->currentPage() == $i ? 'background:#ffc107;border-color:#ffc107;color:#000;font-weight:bold;' : 'background:#101438;border-color:#28306e;color:#fff;' }}">
                            {{ $i }}
                        </a>
                    </li>
                @endfor

                @if($users->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $users->nextPageUrl() }}" style="background:#101438;border-color:#28306e;color:#ffc107;">Sau &raquo;</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link" style="background:#101438;border-color:#28306e;color:#6c757d;">Sau &raquo;</span></li>
                @endif
            </ul>
        </nav>
        <div class="ml-3 text-muted small align-self-center">
            Trang {{ $users->currentPage() }}/{{ $users->lastPage() }} &mdash; Tổng {{ $users->total() }} tài khoản
        </div>
    </div>
    @endif

@endsection
