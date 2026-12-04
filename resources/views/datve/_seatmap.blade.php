<div class="p-4 rounded mb-5" style="background-color: #0c0f2b; border: 1px solid #1a2050;" id="seatMapSection">
    <div class="text-center mb-4">
        <h4 class="text-white font-weight-bold mb-1">
            <i class="fas fa-couch text-warning mr-2"></i> BƯỚC 2: CHỌN VỊ TRÍ GHẾ
        </h4>
        <p class="text-muted small">
            Vui lòng chọn đủ <strong class="text-warning">{{ $qtyNorm + $qtyCouple }}</strong> ghế theo số lượng vé bạn đã đăng ký
        </p>
    </div>

    <!-- MÀN HÌNH -->
    <div class="text-center my-4">
        <div style="height: 12px; width: 75%; max-width: 600px; margin: 0 auto; background: linear-gradient(90deg, transparent, #ffeb00, transparent); border-radius: 50% 50% 0 0; box-shadow: 0 0 25px #ffeb00;"></div>
        <div class="small text-muted text-uppercase font-weight-bold mt-2" style="letter-spacing: 3px;">MÀN HÌNH CHIẾU</div>
    </div>

    <!-- LƯỚI GHẾ -->
    <div class="d-flex justify-content-center my-4 overflow-auto py-2">
        <div style="min-width: 480px; max-width: 700px; padding: 20px 30px; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
            @php
                $groupedSeats = collect($danhSachGhe)->groupBy('HangGhe');
            @endphp

            @foreach($groupedSeats as $hangGhe => $seatsInRow)
                <div class="d-flex align-items-center justify-content-center mb-2">
                    <div style="width: 30px; font-weight: bold; color: #ffeb00; text-align: center;">{{ $hangGhe }}</div>
                    <div class="d-flex justify-content-center flex-wrap">
                        @foreach($seatsInRow->sortBy('SoGhe') as $seat)
                            @php
                                $loai = strtolower($seat['LoaiGhe']);
                                $isVip = str_contains($loai, 'vip');
                                $isCouple = str_contains($loai, 'doi');
                                $isBooked = ($seat['TrangThai'] == 1 || $seat['TrangThai'] == 2);
                            @endphp

                            <button type="button" 
                                    class="seat-btn {{ $isBooked ? 'seat-booked' : 'seat-available' }} {{ $isVip ? 'seat-vip' : '' }} {{ $isCouple ? 'seat-couple' : '' }}"
                                    data-id="{{ $seat['GheID'] }}"
                                    data-maghe="{{ $seat['MaGhe'] }}"
                                    data-loai="{{ $seat['LoaiGhe'] }}"
                                    data-price="{{ $seat['GiaVe'] }}"
                                    {{ $isBooked ? 'disabled' : '' }}
                                    onclick="toggleSeat(this)">
                                {{ $seat['MaGhe'] }}
                            </button>
                        @endforeach
                    </div>
                    <div style="width: 30px; font-weight: bold; color: #ffeb00; text-align: center;">{{ $hangGhe }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- CHÚ THÍCH GHẾ (LEGEND) -->
    <div class="d-flex justify-content-center flex-wrap gap-3 my-4 small text-muted">
        <div class="d-flex align-items-center mx-3">
            <span class="legend-box" style="background:#fff; border: 1px solid #999;"></span> Ghế thường
        </div>
        <div class="d-flex align-items-center mx-3">
            <span class="legend-box" style="background:#e91e63; border: 1px solid #ff9bb5;"></span> Ghế VIP
        </div>
        <div class="d-flex align-items-center mx-3">
            <span class="legend-box" style="background:#9c27b0; width: 40px; border: 1px solid #ba68c8;"></span> Ghế Đôi (Sweetbox)
        </div>
        <div class="d-flex align-items-center mx-3">
            <span class="legend-box" style="background:#ffeb00; border: 1px solid #ffeb00;"></span> Đang chọn
        </div>
        <div class="d-flex align-items-center mx-3">
            <span class="legend-box" style="background:#555; border: 1px solid #444;"></span> Đã bán / Đang giữ
        </div>
    </div>

    <!-- FORM XÁC NHẬN CHỌN GHẾ -->
    <form action="{{ route('datve.confirmseats') }}" method="POST" id="confirmSeatsForm" class="mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
        @csrf
        <input type="hidden" name="lichChieuId" value="{{ $lichChieuId }}">
        <input type="hidden" name="seatIds" id="selectedSeatIdsInput" value="">

        <div class="d-flex justify-content-between align-items-center flex-wrap">
            <div class="mb-2 mb-md-0">
                <div class="text-white">
                    Ghế đã chọn: <strong id="selectedSeatsList" class="text-warning h6 font-weight-bold">Chưa chọn ghế nào</strong>
                </div>
                <div class="text-muted small">
                    Đã chọn <strong id="selectedCount" class="text-white">0</strong> / {{ $qtyNorm + $qtyCouple }} ghế
                </div>
            </div>

            <button type="submit" class="btn btn-warning px-4 py-2 font-weight-bold" id="btnConfirmSubmit" disabled>
                <i class="fas fa-credit-card mr-1"></i> TIẾP TỤC ĐẾN BƯỚC THANH TOÁN
            </button>
        </div>
    </form>
</div>

<style>
    .seat-btn {
        width: 38px;
        height: 32px;
        margin: 4px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #888;
        background-color: #fff;
        color: #111;
        cursor: pointer;
        transition: all 0.15s ease-in-out;
    }
    .seat-btn:hover:not(:disabled) {
        transform: scale(1.15);
        box-shadow: 0 0 10px rgba(255,235,0,0.5);
    }
    .seat-vip {
        background-color: #e91e63 !important;
        color: #fff !important;
        border-color: #ff9bb5 !important;
    }
    .seat-couple {
        background-color: #9c27b0 !important;
        color: #fff !important;
        width: 78px;
        border-color: #ba68c8 !important;
    }
    .seat-booked {
        background-color: #444 !important;
        color: #777 !important;
        border-color: #333 !important;
        cursor: not-allowed;
    }
    .seat-selected {
        background-color: #ffeb00 !important;
        color: #000 !important;
        border-color: #ffeb00 !important;
        box-shadow: 0 0 12px #ffeb00 !important;
        transform: scale(1.08);
    }
    .legend-box {
        display: inline-block;
        width: 20px;
        height: 16px;
        border-radius: 4px;
        margin-right: 6px;
    }
</style>

<script>
    var maxAllowedSeats = {{ $qtyNorm + $qtyCouple }};
    var selectedSeats = [];

    function toggleSeat(btn) {
        var $btn = $(btn);
        var id = $btn.data('id');
        var maghe = $btn.data('maghe');

        if ($btn.hasClass('seat-selected')) {
            // Unselect
            $btn.removeClass('seat-selected');
            selectedSeats = selectedSeats.filter(s => s.id !== id);
        } else {
            // Select
            if (selectedSeats.length >= maxAllowedSeats) {
                alert('Bạn đã chọn đủ ' + maxAllowedSeats + ' ghế! Vui lòng bỏ bớt nếu muốn đổi vị trí.');
                return;
            }
            $btn.addClass('seat-selected');
            selectedSeats.push({ id: id, maghe: maghe });
        }

        updateSelectedSeatsUI();
    }

    function updateSelectedSeatsUI() {
        var count = selectedSeats.length;
        $('#selectedCount').text(count);

        if (count > 0) {
            var names = selectedSeats.map(s => s.maghe).join(', ');
            var ids = selectedSeats.map(s => s.id).join(',');
            $('#selectedSeatsList').text(names);
            $('#selectedSeatIdsInput').val(ids);
        } else {
            $('#selectedSeatsList').text('Chưa chọn ghế nào');
            $('#selectedSeatIdsInput').val('');
        }

        // Enable or disable submit button
        if (count === maxAllowedSeats && count > 0) {
            $('#btnConfirmSubmit').prop('disabled', false).addClass('pulse-btn');
        } else {
            $('#btnConfirmSubmit').prop('disabled', true).removeClass('pulse-btn');
        }
    }
</script>
