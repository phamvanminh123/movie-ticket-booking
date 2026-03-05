@extends('frontend.layout')
@section('title', 'Vé của tôi')

@section('content')
<div class="row justify-content-center mb-5">
    <div class="col-md-10">
        <h2 class="fw-bold text-white mb-4"><span class="text-primary">|</span> LỊCH SỬ ĐẶT VÉ</h2>
        
        @if($bookings->isEmpty())
            <div class="alert alert-dark border-secondary text-center py-5 shadow-sm rounded-4">
                <i class="bi bi-ticket-detailed fs-1 text-secondary mb-3 d-block"></i>
                <h5 class="text-muted">Bạn chưa đặt vé nào cả.</h5>
                <a href="{{ route('home') }}" class="btn btn-primary fw-bold px-4 py-2 mt-3 rounded-pill">Xem phim ngay</a>
            </div>
        @else
            <div class="row g-4">
                @foreach($bookings as $booking)
                <div class="col-md-6">
                    <div class="card bg-dark border-secondary text-white h-100 shadow-lg rounded-4 overflow-hidden position-relative">
                        <div class="position-absolute top-0 end-0 bg-success text-white px-3 py-1 rounded-bottom-3 fw-bold small" style="right: 20px !important;">
                            Thành công
                        </div>

                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3 text-warning border-bottom border-secondary pb-3">
                                {{ $booking->showtime->movie->name }}
                            </h5>
                            
                            <div class="d-flex justify-content-between mb-2 small text-light">
                                <span><i class="bi bi-shop me-2 text-primary"></i>Rạp:</span>
                                <span class="fw-bold">{{ $booking->showtime->cinema->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small text-light">
                                <span><i class="bi bi-door-open me-2 text-primary"></i>Phòng:</span>
                                <span class="fw-bold">{{ $booking->showtime->room->name }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 small text-light">
                                <span><i class="bi bi-clock me-2 text-primary"></i>Thời gian:</span>
                                <span class="fw-bold text-info">{{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->showtime->date)->format('d/m/Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 small text-light">
                                <span><i class="bi bi-ui-checks-grid me-2 text-primary"></i>Ghế:</span>
                                <span class="fw-bold text-white fs-6">{{ $booking->seats }}</span>
                            </div>
                            
                            <div class="bg-secondary bg-opacity-25 p-3 rounded-3 d-flex justify-content-between align-items-center mb-4">
                                <span class="text-secondary small">Tổng tiền:</span>
                                <span class="text-danger fw-bold fs-5">{{ number_format($booking->total_price) }}đ</span>
                            </div>

                            <a href="{{ route('booking.success', $booking->id) }}" class="btn btn-outline-info w-100 fw-bold rounded-pill">
                                <i class="bi bi-qr-code-scan me-2"></i>Xem Lại Mã Vé
                            </a>

                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection