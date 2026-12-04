@extends('layouts.app')

@section('title', 'Thêm Lịch Chiếu')

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.quanly') }}" class="text-warning">
            <i class="fas fa-arrow-left mr-1"></i> Bảng điều khiển Admin
        </a>
    </div>

    <div class="row">
        <!-- FORM TẠO SUẤT CHIẾU MỚI -->
        <div class="col-lg-6 mb-4">
            <div class="p-4 rounded h-100" style="background-color: #101438; border: 1px solid #1a2050;">
                <h2 class="h4 font-weight-bold text-white mb-4 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                    <i class="fas fa-calendar-plus text-warning mr-2"></i> THÊM SUẤT CHIẾU MỚI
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

                <form action="{{ route('admin.themlichchieu.post') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label class="text-muted small font-weight-bold">Chọn bộ phim <span class="text-danger">*</span></label>
                        <select name="PhimID" id="selectPhim" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" onchange="onMovieChange(this.value)">
                            <option value="">-- Chọn phim cần xếp lịch --</option>
                            @foreach($danhSachPhim as $p)
                                <option value="{{ $p->PhimID }}" {{ $phimId == $p->PhimID ? 'selected' : '' }}>
                                    {{ $p->TenPhim }} ({{ $p->ThoiLuong ?? 120 }}p)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-muted small font-weight-bold">Chọn cụm rạp <span class="text-danger">*</span></label>
                            <select id="selectRap" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" onchange="loadRooms(this.value)">
                                <option value="">-- Chọn rạp --</option>
                                @foreach($danhSachRap as $r)
                                    <option value="{{ $r->RapID }}">{{ $r->TenRap }} ({{ $r->ThanhPho }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="text-muted small font-weight-bold">Phòng chiếu <span class="text-danger">*</span></label>
                            <select name="PhongID" id="selectPhong" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" required>
                                <option value="">-- Chọn rạp trước --</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="text-muted small font-weight-bold">Ngày chiếu <span class="text-danger">*</span></label>
                            <input type="date" name="NgayChieu" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-6 form-group">
                            <label class="text-muted small font-weight-bold">Giờ bắt đầu <span class="text-danger">*</span></label>
                            <input type="time" name="GioChieu" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;" value="18:30" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="text-muted small font-weight-bold">Định dạng chiếu</label>
                        <select name="DinhDang" class="form-control" style="background:#171d4d; color:#fff; border-color:#28306e;">
                            <option value="2D">2D Digital</option>
                            <option value="3D">3D Digital</option>
                            <option value="IMAX 2D">IMAX 2D</option>
                            <option value="4DX">4DX</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-warning btn-block font-weight-bold py-2 mt-4">
                        <i class="fas fa-plus mr-1"></i> XÁC NHẬN TẠO SUẤT CHIẾU
                    </button>
                </form>
            </div>
        </div>

        <!-- DANH SÁCH LỊCH CHIẾU CỦA PHIM HIỆN TẠI -->
        <div class="col-lg-6 mb-4">
            <div class="p-4 rounded h-100" style="background-color: #101438; border: 1px solid #1a2050;">
                <h4 class="text-white font-weight-bold mb-3 border-bottom pb-3" style="border-color: rgba(255,255,255,0.1) !important;">
                    <i class="fas fa-list text-info mr-2"></i> Lịch Chiếu Hiện Tại
                    @if($currentPhim)
                        <span class="text-warning small d-block mt-1 font-weight-normal">Phim: <strong>{{ $currentPhim->TenPhim }}</strong></span>
                    @endif
                </h4>

                @if($currentPhim && count($lichChieuHienTai) > 0)
                    <div class="table-responsive" style="max-height: 480px; overflow-y: auto;">
                        <table class="table table-dark table-sm table-hover mb-0" style="background:transparent;">
                            <thead>
                                <tr class="text-muted small">
                                    <th>Thời Gian</th>
                                    <th>Rạp Chiếu</th>
                                    <th>Phòng</th>
                                    <th>Định Dạng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lichChieuHienTai as $lc)
                                    <tr>
                                        <td class="text-warning font-weight-bold align-middle">
                                            {{ $lc->ThoiGianBatDau ? $lc->ThoiGianBatDau->format('H:i d/m/Y') : '' }}
                                        </td>
                                        <td class="align-middle">{{ $lc->phongChieu->rapChieu->TenRap ?? 'MOVANA' }}</td>
                                        <td class="align-middle">{{ $lc->phongChieu->TenPhong ?? '' }}</td>
                                        <td class="align-middle"><span class="badge badge-secondary">{{ $lc->DinhDang }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                        <p>Chọn một bộ phim ở khung bên trái để xem các suất chiếu hiện tại của phim đó.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    var rapData = @json($danhSachRap);

    function onMovieChange(phimId) {
        if (phimId) {
            window.location.href = "{{ route('admin.themlichchieu') }}?phimId=" + phimId;
        }
    }

    function loadRooms(rapId) {
        var phongSelect = $('#selectPhong');
        phongSelect.empty();

        if (!rapId) {
            phongSelect.append('<option value="">-- Chọn rạp trước --</option>');
            return;
        }

        var foundRap = rapData.find(r => r.RapID == rapId);
        if (foundRap && foundRap.phong_chieus && foundRap.phong_chieus.length > 0) {
            foundRap.phong_chieus.forEach(function (phong) {
                phongSelect.append(`<option value="${phong.PhongID}">${phong.TenPhong}</option>`);
            });
        } else {
            phongSelect.append('<option value="">Không có phòng chiếu nào</option>');
        }
    }
</script>
@endsection
