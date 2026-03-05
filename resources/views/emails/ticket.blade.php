<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px; }
        .ticket-box { max-width: 500px; margin: 0 auto; background: #fff; border-radius: 10px; padding: 20px; border-top: 5px solid #3b82f6; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .header { text-align: center; border-bottom: 1px dashed #ccc; padding-bottom: 15px; margin-bottom: 15px; }
        .header h2 { color: #3b82f6; margin: 0; }
        .info { line-height: 1.6; color: #333; }
        .info span { font-weight: bold; }
        .qr-code { text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px dashed #ccc; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #888; }
    </style>
</head>
<body>
    <div class="ticket-box">
        <div class="header">
            <h2>CINE TICKET</h2>
            <p>Cảm ơn bạn đã đặt vé!</p>
        </div>
        
        <div class="info">
            <p>Xin chào <span>{{ auth()->user()->name ?? 'Quý khách' }}</span>,</p>
            <p>Bạn vừa thanh toán thành công đơn hàng <span>#{{ $booking->id }}</span>.</p>
            <p>🎬 <strong>Phim:</strong> {{ $booking->showtime->movie->name ?? 'N/A' }}</p>
            <p>🏪 <strong>Rạp:</strong> {{ $booking->showtime->cinema->name ?? 'N/A' }}</p>
            <p>⏰ <strong>Giờ chiếu:</strong> {{ $booking->showtime->start_time ?? 'N/A' }}</p>
            <p>💺 <strong>Ghế ngồi:</strong> {{ $booking->seats ?? 'Đang cập nhật' }}</p>
            <p>💰 <strong>Tổng tiền:</strong> <span style="color: #e63946;">{{ number_format($booking->total_price) }} VNĐ</span></p>
        </div>

        <div class="qr-code">
            <p>Vui lòng đưa mã QR này cho nhân viên soát vé:</p>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=CINE-TICKET-{{ $booking->id }}" alt="QR Code">
        </div>

        <div class="footer">
            <p>Chúc bạn xem phim vui vẻ!<br>&copy; 2026 Cine Ticket System</p>
        </div>
    </div>
</body>
</html>