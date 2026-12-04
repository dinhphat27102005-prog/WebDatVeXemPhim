@extends('layouts.app')

@section('title', 'Hỗ Trợ Khách Hàng - Cổng Nhân Viên')

@section('content')
    <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="h3 font-weight-bold text-white mb-1">
                <i class="fas fa-headset text-warning mr-2"></i> CỔNG HỖ TRỢ KHÁCH HÀNG & TÍCH ĐIỂM
            </h1>
            <p class="text-muted small mb-0">Dành cho Nhân viên hỗ trợ rạp kiểm tra thành viên và cộng điểm vé offline</p>
        </div>
        <span class="badge badge-info px-3 py-2 font-weight-bold">Nhân Viên Rạp</span>
    </div>

    <!-- TÍCH ĐIỂM THỦ CÔNG NẾU CÓ ORDER ID -->
    @if($pendingOrderId)
        <div class="p-4 rounded mb-4" style="background:#192055; border: 2px solid #ffeb00;">
            <h5 class="text-warning font-weight-bold mb-2">
                <i class="fas fa-coins mr-1"></i> Đang chọn tích điểm cho Đơn hàng #{{ $pendingOrderId }}
            </h5>
            <p class="text-white small mb-3">Vui lòng tìm kiếm khách hàng phía dưới và bấm nút <strong>"Tích Điểm Vào Khách Này"</strong>.</p>
        </div>
    @endif

    <!-- TÌM KIẾM KHÁCH HÀNG -->
    <div class="p-3 rounded mb-4" style="background-color: #101438; border: 1px solid #1a2050;">
        <form action="{{ route('hotro.index') }}" method="GET" class="row align-items-center">
            @if($pendingOrderId)
                <input type="hidden" name="pendingOrderId" value="{{ $pendingOrderId }}">
            @endif
            <div class="col-md-9 mb-2 mb-md-0">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text bg-transparent border-right-0 text-muted" style="border-color:#28306e;">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                    <input type="text" name="searchKeyword" class="form-control border-left-0" 
                           placeholder="Tìm kiếm khách hàng theo họ tên, số điện thoại, email..." 
                           value="{{ $searchKeyword }}" style="background:#171d4d; color:#fff; border-color:#28306e;">
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-warning btn-block font-weight-bold">
                    <i class="fas fa-search mr-1"></i> TÌM KHÁCH HÀNG
                </button>
            </div>
        </form>
    </div>

    <!-- DANH SÁCH KHÁCH HÀNG -->
    <div class="p-4 rounded" style="background-color: #101438; border: 1px solid #1a2050;">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0" style="background:transparent;">
                <thead>
                    <tr style="border-bottom: 2px solid #28306e;" class="text-muted small text-uppercase">
                        <th>Mã KH</th>
                        <th>Họ và Tên</th>
                        <th>Số Điện Thoại</th>
                        <th>Email</th>
                        <th>Điểm Tích Lũy</th>
                        <th>Ngày Tham Gia</th>
                        @if($pendingOrderId)
                            <th class="text-center">Thao Tác</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $kh)
                        <tr>
                            <td class="align-middle text-warning font-weight-bold">{{ $kh->ma_khach_hang }}</td>
                            <td class="align-middle font-weight-bold text-white">{{ $kh->TenDayDu }}</td>
                            <td class="align-middle"><i class="fas fa-phone mr-1 text-muted"></i> {{ $kh->SoDienThoai }}</td>
                            <td class="align-middle small">{{ $kh->Email }}</td>
                            <td class="align-middle">
                                <span class="badge badge-warning font-weight-bold px-2 py-1">{{ number_format($kh->DiemThanhVien) }} điểm</span>
                            </td>
                            <td class="align-middle text-muted small">
                                {{ $kh->NgayTaoTaiKhoan ? date('d/m/Y', strtotime($kh->NgayTaoTaiKhoan)) : '-' }}
                            </td>
                            @if($pendingOrderId)
                                <td class="align-middle text-center">
                                    <form action="{{ route('hotro.tichdiem') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="orderId" value="{{ $pendingOrderId }}">
                                        <input type="hidden" name="targetKhachId" value="{{ $kh->KhachHangID }}">
                                        <button type="submit" class="btn btn-sm btn-success font-weight-bold">
                                            <i class="fas fa-plus-circle mr-1"></i> Tích Điểm
                                        </button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $pendingOrderId ? 7 : 6 }}" class="text-center py-4 text-muted">
                                Không tìm thấy khách hàng nào phù hợp với từ khóa "{{ $searchKeyword }}".
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
