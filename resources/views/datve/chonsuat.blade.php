@extends('layouts.app')

@section('title', 'Chọn Suất Chiếu - ' . $phim->TenPhim)

@section('styles')
<style>
    .booking-hero {
        background: linear-gradient(180deg, #161b47 0%, #060922 100%);
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
        border: 1px solid #1a2050;
    }
    .date-tabs {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 35px;
        flex-wrap: wrap;
    }
    .date-item {
        border: 1px solid #ffeb00;
        color: #ffeb00;
        padding: 12px 20px;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        transition: all 0.25s;
        min-width: 110px;
        background: rgba(255, 235, 0, 0.05);
    }
    .date-item:hover, .date-item.active {
        background-color: #ffeb00;
        color: #060922;
        font-weight: 700;
        box-shadow: 0 0 15px rgba(255, 235, 0, 0.4);
        transform: translateY(-2px);
    }
    .day-number {
        font-size: 1.6rem;
        display: block;
        line-height: 1.1;
        font-weight: 800;
    }
    .day-name {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .cinema-item {
        background-color: #12173f;
        margin-bottom: 20px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #1d2566;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    }
    .cinema-header {
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #161d4e;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .cinema-name {
        color: #ffeb00;
        font-size: 1.15rem;
        font-weight: 700;
    }
    .time-slots {
        padding: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }
    .btn-time {
        border: 1px solid rgba(255,255,255,0.3);
        color: #fff;
        padding: 8px 18px;
        border-radius: 6px;
        text-decoration: none;
        transition: 0.2s;
        display: inline-flex;
        align-items: center;
        background: rgba(255,255,255,0.05);
        font-weight: 600;
    }
    .btn-time:hover {
        background-color: #ffeb00;
        color: #000;
        border-color: #ffeb00;
        text-decoration: none;
        transform: scale(1.05);
    }
    .btn-time.selected-slot {
        background-color: #ffeb00 !important;
        color: #000 !important;
        border-color: #ffeb00 !important;
        box-shadow: 0 0 10px #ffeb00;
    }
    .format-tag {
        font-size: 0.7rem;
        background: #e50914;
        color: #fff;
        padding: 2px 6px;
        border-radius: 3px;
        margin-right: 8px;
        font-weight: 700;
    }
</style>
@endsection

@section('content')
    <div class="mb-3">
        <a href="{{ route('home.phimdangchieu') }}" class="text-warning">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại danh sách phim
        </a>
    </div>

    <div class="booking-hero">
        <div class="row align-items-center">
            <div class="col-md-2 col-4 mb-3 mb-md-0 text-center">
                <img src="{{ $phim->poster_url }}" alt="{{ $phim->TenPhim }}" class="img-fluid rounded shadow" style="max-height: 180px;">
            </div>
            <div class="col-md-10 col-8">
                <span class="badge badge-danger mb-2 px-2 py-1">{{ $phim->PhanLoaiDoTuoi ?: '18+' }}</span>
                <h1 class="h3 font-weight-bold text-white mb-2">{{ $phim->TenPhim }}</h1>
                <p class="text-muted small mb-0">
                    <i class="fas fa-tags mr-1 text-warning"></i> {{ $phim->theLoai->TenTheLoai ?? 'Phim' }}
                    <span class="mx-2">•</span>
                    <i class="far fa-clock mr-1"></i> {{ $phim->ThoiLuong ?? 120 }} phút
                    <span class="mx-2">•</span>
                    <i class="fas fa-video mr-1"></i> 2D / 3D Digital
                </p>
            </div>
        </div>
    </div>

    <!-- DATE TABS -->
    <div class="date-tabs">
        @foreach($cacNgayChieu as $idx => $ngayStr)
            @php
                $d = \Carbon\Carbon::parse($ngayStr);
                $dayOfWeekName = $d->isToday() ? 'Hôm nay' : ($d->isTomorrow() ? 'Ngày mai' : 'Thứ ' . ($d->dayOfWeek == 0 ? 'CN' : $d->dayOfWeek + 1));
            @endphp
            <div class="date-item {{ $idx === 0 ? 'active' : '' }}" onclick="showScheduleByDate('{{ $ngayStr }}', this)">
                <span class="day-number">{{ $d->format('d') }}</span>
                <span class="day-name">{{ $dayOfWeekName }} (T{{ $d->format('m') }})</span>
            </div>
        @endforeach
    </div>

    <!-- DANH SÁCH RẠP & SUẤT CHIẾU -->
    <div style="max-width: 950px; margin: 0 auto;">
        <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom" style="border-color: rgba(255,255,255,0.1) !important;">
            <h3 class="h5 font-weight-bold text-uppercase text-warning m-0">
                <i class="fas fa-map-marker-alt mr-2"></i> Danh Sách Rạp & Suất Chiếu
            </h3>

            <div class="d-flex align-items-center">
                <span class="text-muted small mr-2 text-uppercase">Khu vực:</span>
                <select id="cityFilter" class="form-control form-control-sm text-warning font-weight-bold" 
                        style="background: #12173f; border-color: #ffeb00; width: auto;" onchange="filterByCity()">
                    <option value="all">Tất cả khu vực</option>
                    @foreach($danhSachThanhPho as $city)
                        <option value="{{ $city }}">{{ $city }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @foreach($cacNgayChieu as $idx => $ngayStr)
            <div id="schedule-{{ $ngayStr }}" class="schedule-group" style="display: {{ $idx === 0 ? 'block' : 'none' }};">
                @php $rapList = $lichChieuTheoNgay[$ngayStr] ?? []; @endphp

                @forelse($rapList as $rap)
                    <div class="cinema-item" data-city="{{ $rap['ThanhPho'] }}">
                        <div class="cinema-header">
                            <div>
                                <div class="cinema-name">{{ $rap['TenRap'] }}</div>
                                <div class="small text-muted"><i class="fas fa-map-pin mr-1 text-warning"></i> {{ $rap['DiaChi'] }}</div>
                            </div>
                            <span class="badge badge-light text-dark font-weight-bold">{{ $rap['ThanhPho'] }}</span>
                        </div>
                        <div class="time-slots">
                            @foreach($rap['DanhSachSuatChieu'] as $suat)
                                <a href="javascript:void(0)" class="btn-time" onclick="loadTicketSection({{ $suat['LichChieuID'] }}, this)">
                                    <span class="format-tag">{{ $suat['DinhDang'] }}</span>
                                    <span>{{ $suat['GioChieu'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-film fa-3x mb-3"></i>
                        <p>Không có suất chiếu nào vào ngày này.</p>
                    </div>
                @endforelse
            </div>
        @endforeach
    </div>

    <!-- TICKET & SEAT MAP SECTIONS AJAX CONTAINER -->
    <div id="ticket-selection-wrapper" class="mt-5"></div>
@endsection

@section('scripts')
<script>
    function showScheduleByDate(dateStr, element) {
        $('.schedule-group').hide();
        $('#schedule-' + dateStr).fadeIn();

        $('.date-item').removeClass('active');
        $(element).addClass('active');

        filterByCity();
    }

    function filterByCity() {
        var selectedCity = $('#cityFilter').val();
        var visibleGroup = $('.schedule-group:visible');

        visibleGroup.find('.cinema-item').each(function () {
            var cinemaCity = $(this).data('city');
            if (selectedCity === 'all' || selectedCity === cinemaCity) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }

    function loadTicketSection(lichChieuId, btnElement) {
        $('.btn-time').removeClass('selected-slot');
        $(btnElement).addClass('selected-slot');

        $('#ticket-selection-wrapper').html(`
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-2x text-warning"></i>
                <p class="mt-2 text-muted">Đang tải sơ đồ đặt vé...</p>
            </div>
        `);

        $('html, body').animate({
            scrollTop: $("#ticket-selection-wrapper").offset().top - 120
        }, 500);

        $.ajax({
            url: "{{ route('datve.ticketselection') }}",
            data: { lichChieuId: lichChieuId },
            success: function (html) {
                $('#ticket-selection-wrapper').html(html);
            },
            error: function () {
                alert("Lỗi tải thông tin vé! Vui lòng thử lại.");
            }
        });
    }
</script>
@endsection
