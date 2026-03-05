@extends('frontend.layout')
@section('title', 'Chọn Ghế - ' . $showtime->movie->name)

@section('content')
<style>
    /* HIỆU ỨNG RẠP CHIẾU PHIM XỊN XÒ */
    .screen-curved {
        height: 80px;
        background: radial-gradient(circle at top, #cbd5e1 0%, #1e293b 70%);
        border-top-left-radius: 50% 100%;
        border-top-right-radius: 50% 100%;
        box-shadow: 0 20px 40px rgba(255, 255, 255, 0.1);
        position: relative;
        margin-bottom: 60px;
        border-top: 2px solid #fff;
    }
    .screen-text {
        position: absolute;
        bottom: -35px;
        left: 50%;
        transform: translateX(-50%);
        color: #94a3b8;
        font-weight: 800;
        letter-spacing: 8px;
        text-transform: uppercase;
    }
    .seat {
        width: 40px; height: 40px;
        background-color: #475569;
        border-radius: 10px 10px 4px 4px;
        margin: 5px;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        color: #f8fafc;
        border-bottom: 5px solid #334155;
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }
    .seat:hover:not(.booked) { 
        background-color: #3b82f6; 
        border-bottom-color: #1d4ed8; 
        transform: translateY(-4px) scale(1.1); 
    }
    .seat.selected { 
        background-color: #10b981; 
        border-bottom-color: #047857; 
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.6); 
        transform: translateY(-2px);
    }
    .seat.booked { 
        background-color: #ef4444; 
        border-bottom-color: #b91c1c; 
        cursor: not-allowed; 
        opacity: 0.5; 
    }
    .seat-row { display: flex; justify-content: center; align-items: center; margin-bottom: 8px; }
    .row-label { width: 35px; text-align: center; font-weight: bold; color: #cbd5e1; font-size: 16px;}
    .legend-box { width: 25px; height: 25px; border-radius: 6px; display: inline-block; margin-right: 10px; vertical-align: middle; border-bottom: 3px solid rgba(0,0,0,0.2);}
</style>

<div class="row mb-4">
    <div class="col-12 text-center">
        <h2 class="text-white fw-bold mb-2">{{ $showtime->movie->name }}</h2>
        <p class="text-secondary fs-5">
            <span class="badge bg-primary me-2">{{ $showtime->cinema->name }}</span> 
            <span class="badge bg-secondary me-2">Phòng: {{ $showtime->room->name }}</span>
            <i class="bi bi-clock text-warning mx-2"></i> {{ \Carbon\Carbon::parse($showtime->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($showtime->date)->format('d/m/Y') }}
        </p>
    </div>
</div>

<div class="row justify-content-center mb-5">
    <div class="col-lg-9">
        <div class="card bg-dark border-secondary p-4 shadow-lg rounded-4">
            
            <div class="screen-curved w-75 mx-auto">
                <div class="screen-text fs-5">MÀN HÌNH</div>
            </div>

            <div class="seats-container overflow-auto pb-4" style="min-height: 300px;">
                @forelse($seatsByRow as $row => $seats)
                    <div class="seat-row">
                        <div class="row-label">{{ $row }}</div>
                        <div class="d-flex flex-wrap justify-content-center">
                            @foreach($seats as $seat)
                                @php
                                    // THUẬT TOÁN ĐÃ SỬA: Tự động tìm số ghế dù bạn đặt tên cột là gì
                                    // Nếu không tìm thấy, nó sẽ tự đếm 1, 2, 3... đắp vào luôn!
                                    $soGhe = (string) ($seat->name ?? $seat->seat_number ?? $seat->number ?? $loop->iteration);
                                    
                                    // Đảm bảo tên ghế chuẩn (VD: Nếu $soGhe là '1' -> ghép thành 'A1')
                                    $seatName = str_starts_with($soGhe, $row) ? $soGhe : $row . $soGhe;
                                    
                                    // Kiểm tra xem ghế đã bán chưa
                                    $isBooked = in_array($seatName, $bookedSeats);
                                    
                                    // Cắt chữ cái lấy mỗi phần số để in vào lòng ghế cho đẹp
                                    $hienThiSo = str_replace($row, '', $soGhe);
                                @endphp
                                
                                <div class="seat {{ $isBooked ? 'booked' : '' }}" 
                                     id="seat-{{ $seatName }}"
                                     @if(!$isBooked) onclick="toggleSeat('{{ $seatName }}')" @endif>
                                    {{ $hienThiSo }}
                                </div>
                            @endforeach
                        </div>
                        <div class="row-label">{{ $row }}</div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-exclamation-triangle fs-1 d-block mb-3"></i>
                        <h5>Sơ đồ ghế đang được cập nhật.</h5>
                    </div>
                @endforelse
            </div>

            <div class="d-flex justify-content-center gap-4 mt-4 pt-3 border-top border-secondary">
                <div class="text-white"><div class="legend-box" style="background: #475569;"></div> Ghế trống</div>
                <div class="text-white"><div class="legend-box" style="background: #10b981;"></div> Ghế đang chọn</div>
                <div class="text-white"><div class="legend-box" style="background: #ef4444; opacity: 0.5;"></div> Ghế đã bán</div>
            </div>
        </div>
    </div>
</div>

<div class="card bg-dark border-primary shadow-lg sticky-bottom mb-4 rounded-4" style="bottom: 20px; z-index: 1000;">
    <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center p-4">
        <div class="mb-3 mb-md-0">
            <h5 class="text-secondary mb-1">Ghế đã chọn:</h5>
            <div id="selectedSeatsDisplay" class="text-warning fw-bold fs-4">...</div>
        </div>
        
        <div class="text-md-end mb-3 mb-md-0">
            <h5 class="text-secondary mb-1">Tổng tiền:</h5>
            <div id="totalPriceDisplay" class="text-danger fw-bold fs-2">0 đ</div>
        </div>

        <form action="{{ route('booking.checkout') }}" method="POST" id="bookingForm">
            @csrf
            <input type="hidden" name="showtime_id" value="{{ $showtime->id }}">
            <input type="hidden" name="seats" id="seatsInput">
            <input type="hidden" name="total_price" id="totalPriceInput">
            
            <button type="button" class="btn btn-primary btn-lg fw-bold px-5 rounded-pill shadow" onclick="submitBooking()">
                TIẾP TỤC BƯỚC THANH TOÁN <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>
    </div>
</div>

<script>
    const TICKET_PRICE = 85000; 
    let selectedSeats = [];

    function toggleSeat(seatName) {
        const seatEl = document.getElementById('seat-' + seatName);
        
        if(seatEl.classList.contains('booked')) return;

        if(seatEl.classList.contains('selected')) {
            seatEl.classList.remove('selected');
            selectedSeats = selectedSeats.filter(s => s !== seatName);
        } else {
            if(selectedSeats.length >= 8) {
                alert('Bạn chỉ được mua tối đa 8 vé trong một lần giao dịch!');
                return;
            }
            seatEl.classList.add('selected');
            selectedSeats.push(seatName);
        }
        updateSummary();
    }

    function updateSummary() {
        const seatsText = selectedSeats.length > 0 ? selectedSeats.sort().join(', ') : '...';
        const totalPrice = selectedSeats.length * TICKET_PRICE;

        document.getElementById('selectedSeatsDisplay').innerText = seatsText;
        document.getElementById('totalPriceDisplay').innerText = new Intl.NumberFormat('vi-VN').format(totalPrice) + ' đ';

        document.getElementById('seatsInput').value = seatsText;
        document.getElementById('totalPriceInput').value = totalPrice;
    }

    function submitBooking() {
        if(selectedSeats.length === 0) {
            alert('Vui lòng chọn ít nhất 1 ghế để tiếp tục!');
            return;
        }
        document.getElementById('bookingForm').submit();
    }
</script>
@endsection