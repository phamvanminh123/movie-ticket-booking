@extends('frontend.layout')
@section('title', 'Đặt Vé Thành Công')

@section('content')
<style>
    /* CSS THIẾT KẾ TẤM VÉ ĐIỆN TỬ CỰC XỊN */
    .ticket-wrap {
        display: flex;
        flex-direction: column;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.5);
        max-width: 800px;
        margin: 0 auto;
        position: relative;
    }
    @media (min-width: 768px) {
        .ticket-wrap { flex-direction: row; }
    }
    .ticket-info {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #f8fafc;
        padding: 40px;
        flex: 2;
        border-right: 2px dashed #475569;
        position: relative;
    }
    /* Hiệu ứng vết rách giữa vé */
    .ticket-info::before, .ticket-info::after {
        content: '';
        position: absolute;
        right: -15px;
        width: 30px;
        height: 30px;
        background: #0f172a; /* Màu trùng với background body */
        border-radius: 50%;
        display: none;
    }
    @media (min-width: 768px) {
        .ticket-info::before, .ticket-info::after { display: block; }
    }
    .ticket-info::before { top: -15px; }
    .ticket-info::after { bottom: -15px; }

    .ticket-qr {
        background: #f8fafc;
        color: #1e293b;
        padding: 40px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    .dashed-line {
        border-bottom: 1px dashed #64748b;
        margin: 20px 0;
    }
</style>

<div class="row mb-5 justify-content-center">
    <div class="col-12 text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-3" style="width: 80px; height: 80px;">
            <i class="bi bi-check-lg" style="font-size: 3rem;"></i>
        </div>
        <h2 class="text-white fw-bold">THANH TOÁN THÀNH CÔNG!</h2>
        <p class="text-secondary fs-5">Cảm ơn bạn đã đặt vé. Dưới đây là vé điện tử của bạn.</p>
    </div>

    <div class="col-12">
        <div class="ticket-wrap">
            
            <div class="ticket-info">
                <h6 class="text-primary fw-bold text-uppercase tracking-wider mb-1">CINE TICKET</h6>
                <h2 class="fw-bold text-warning mb-4">{{ $booking->showtime->movie->name }}</h2>
                
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <span class="text-secondary small d-block">Rạp chiếu</span>
                        <strong class="fs-5">{{ $booking->showtime->cinema->name }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-secondary small d-block">Phòng chiếu</span>
                        <strong class="fs-5">{{ $booking->showtime->room->name }}</strong>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <span class="text-secondary small d-block">Ngày chiếu</span>
                        <strong class="fs-5 text-info">{{ \Carbon\Carbon::parse($booking->showtime->date)->format('d/m/Y') }}</strong>
                    </div>
                    <div class="col-6">
                        <span class="text-secondary small d-block">Giờ chiếu</span>
                        <strong class="fs-5 text-info">{{ \Carbon\Carbon::parse($booking->showtime->start_time)->format('H:i') }}</strong>
                    </div>
                </div>

                <div class="dashed-line"></div>

                <div class="row g-3 align-items-center">
                    <div class="col-8">
                        <span class="text-secondary small d-block">Ghế ngồi</span>
                        <strong class="fs-3 text-white">{{ $booking->seats }}</strong>
                    </div>
                    <div class="col-4 text-end">
                        <span class="text-secondary small d-block">Tổng tiền</span>
                        <strong class="fs-5 text-danger">{{ number_format($booking->total_price) }}đ</strong>
                    </div>
                </div>

                @if($booking->combos)
                <div class="row g-3 align-items-center mt-2">
                    <div class="col-12">
                        <span class="text-secondary small d-block"><i class="bi bi-cup-straw me-1"></i>Bắp Nước (Combo)</span>
                        <strong class="fs-5 text-warning">{{ $booking->combos }}</strong>
                    </div>
                </div>
                @endif
            </div>

            <div class="ticket-qr">
                <h5 class="fw-bold text-dark mb-1">MÃ VÉ CỦA BẠN</h5>
                <p class="text-muted small mb-3">Đưa mã này cho nhân viên soát vé</p>
                
                <div class="p-2 border border-2 border-dark rounded mb-3 bg-white">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=CINE-{{ $booking->id }}-{{ $booking->customer_phone }}" alt="QR Ticket" class="img-fluid">
                </div>
                
                <h3 class="fw-bold tracking-widest text-dark mb-3">#{{ sprintf('%06d', $booking->id) }}</h3>
                
                <div class="w-100 text-start bg-light p-3 rounded">
                    <div class="small text-muted">Khách hàng:</div>
                    <div class="fw-bold text-dark text-truncate">{{ $booking->customer_name }}</div>
                    <div class="small text-muted mt-2">SĐT:</div>
                    <div class="fw-bold text-dark">{{ $booking->customer_phone }}</div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-12 text-center mt-5">
        <a href="{{ route('home') }}" class="btn btn-outline-light px-4 py-2 me-2"><i class="bi bi-house-door me-2"></i>Về Trang Chủ</a>
        <a href="{{ route('user.tickets') }}" class="btn btn-primary px-4 py-2 fw-bold"><i class="bi bi-ticket-detailed me-2"></i>Xem Vé Của Tôi</a>
    </div>
</div>
@endsection