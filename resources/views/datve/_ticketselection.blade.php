<div class="p-4 rounded mb-5" style="background-color: #12173f; border: 1px solid #1f2766;" id="ticketSection">
    <div class="row align-items-center mb-4 pb-3 border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
        <div class="col-md-8">
            <h4 class="text-white font-weight-bold mb-1">
                <i class="fas fa-ticket-alt text-warning mr-2"></i> BƯỚC 1: CHỌN SỐ LƯỢNG VÉ
            </h4>
            <p class="text-muted small mb-0">
                Phim: <strong class="text-white">{{ $lich->phim->TenPhim }}</strong> | 
                Rạp: <strong class="text-warning">{{ $lich->phongChieu->rapChieu->TenRap }}</strong> ({{ $lich->phongChieu->TenPhong }}) | 
                Suất: <strong class="text-white">{{ $lich->ThoiGianBatDau->format('H:i d/m/Y') }}</strong>
            </p>
        </div>
        <div class="col-md-4 text-md-right mt-3 mt-md-0">
            <span class="badge badge-warning px-3 py-2 font-weight-bold" style="font-size: 0.9rem;">
                {{ $lich->DinhDang }} Phụ đề
            </span>
        </div>
    </div>

    <!-- TICKET BOXES -->
    <div class="row">
        @foreach($ticketTypes as $ticket)
            <div class="col-md-4 mb-3">
                <div class="p-3 rounded text-center" style="background: rgba(255,255,255,0.04); border: 1px solid #28306e;">
                    <h6 class="font-weight-bold text-uppercase text-white mb-1">
                        @if(strtolower($ticket->LoaiGhe) === 'vip')
                            <span class="badge badge-danger">VIP</span>
                        @elseif(strtolower($ticket->LoaiGhe) === 'doi')
                            <span class="badge badge-info">Đôi</span>
                        @else
                            <span class="badge badge-secondary">Thường</span>
                        @endif
                        Ghế {{ $ticket->LoaiGhe }}
                    </h6>
                    <div class="text-warning font-weight-bold h5 my-2">
                        {{ number_format($ticket->GiaTien, 0, ',', '.') }} đ
                    </div>

                    <div class="d-flex justify-content-center align-items-center mt-3">
                        <button type="button" class="btn btn-sm btn-outline-light px-3 font-weight-bold" 
                                onclick="changeTicketQty('{{ $ticket->LoaiGhe }}', -1)">-</button>
                        <input type="text" id="qty_{{ $ticket->LoaiGhe }}" 
                               data-loai="{{ $ticket->LoaiGhe }}"
                               data-price="{{ $ticket->GiaTien }}"
                               class="form-control form-control-sm text-center font-weight-bold mx-2 ticket-qty-input" 
                               value="0" readonly style="width: 50px; background: transparent; color: #fff; border-color: #ffeb00;">
                        <button type="button" class="btn btn-sm btn-outline-light px-3 font-weight-bold" 
                                onclick="changeTicketQty('{{ $ticket->LoaiGhe }}', 1)">+</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- TOTAL BAR & PROCEED -->
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
        <div>
            <span class="text-muted">Tổng số vé: <strong id="totalTicketCount" class="text-white">0</strong> vé</span>
            <div class="text-muted small">Tạm tính: <strong id="totalTicketPrice" class="text-warning font-weight-bold h5">0 đ</strong></div>
        </div>

        <button type="button" class="btn btn-warning px-4 py-2 font-weight-bold" onclick="proceedToSeatMap({{ $lich->LichChieuID }})">
            TIẾP TỤC CHỌN GHẾ <i class="fas fa-arrow-right ml-1"></i>
        </button>
    </div>
</div>

<!-- SEAT MAP CONTAINER -->
<div id="seat-map-wrapper"></div>

<script>
    function changeTicketQty(loaiGhe, delta) {
        var input = $('#qty_' + loaiGhe);
        var curVal = parseInt(input.val()) || 0;
        var newVal = Math.max(0, Math.min(8, curVal + delta));
        input.val(newVal);
        updateTicketTotals();
    }

    function updateTicketTotals() {
        var totalCount = 0;
        var totalPrice = 0;
        $('.ticket-qty-input').each(function () {
            var count = parseInt($(this).val()) || 0;
            var price = parseFloat($(this).data('price')) || 0;
            totalCount += count;
            totalPrice += count * price;
        });
        $('#totalTicketCount').text(totalCount);
        $('#totalTicketPrice').text(totalPrice.toLocaleString('vi-VN') + ' đ');
    }

    function proceedToSeatMap(lichChieuId) {
        var totalCount = 0;
        var qtyNorm = 0;
        var qtyCouple = 0;

        $('.ticket-qty-input').each(function () {
            var loai = $(this).data('loai').toLowerCase();
            var count = parseInt($(this).val()) || 0;
            totalCount += count;
            if (loai === 'doi') {
                qtyCouple += count;
            } else {
                qtyNorm += count;
            }
        });

        if (totalCount === 0) {
            alert('Vui lòng chọn ít nhất 1 vé để tiếp tục!');
            return;
        }

        $('#seat-map-wrapper').html(`
            <div class="text-center py-5">
                <i class="fas fa-spinner fa-spin fa-2x text-warning"></i>
                <p class="mt-2 text-muted">Đang tải sơ đồ phòng chiếu...</p>
            </div>
        `);

        $('html, body').animate({
            scrollTop: $("#seat-map-wrapper").offset().top - 100
        }, 500);

        $.ajax({
            url: "{{ route('datve.seatmap') }}",
            data: {
                lichChieuId: lichChieuId,
                qtyNorm: qtyNorm,
                qtyCouple: qtyCouple
            },
            success: function (html) {
                $('#seat-map-wrapper').html(html);
            },
            error: function () {
                alert('Lỗi tải sơ đồ ghế! Vui lòng thử lại.');
            }
        });
    }
</script>
