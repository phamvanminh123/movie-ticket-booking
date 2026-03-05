<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Showtime;
use App\Models\Seat;
use Illuminate\Support\Facades\Auth;
use App\Mail\TicketBookingMail; 
use Illuminate\Support\Facades\Mail; 
use Illuminate\Support\Facades\DB; 

class BookingController extends Controller
{
    // Hàm hiển thị Sơ đồ ghế cho khách chọn
    public function seats($id)
    {
        $showtime = Showtime::with(['movie', 'cinema', 'room'])->findOrFail($id);
        
        $seatsByRow = Seat::where('room_id', $showtime->room_id)
            ->get()
            ->groupBy('row');

        // --- THUẬT TOÁN TÌM GHẾ ĐÃ BÁN ---
        $bookings = \App\Models\Booking::where('showtime_id', $id)->pluck('seats')->toArray();
        
        $bookedSeats = [];
        foreach ($bookings as $bookingStr) {
            $arr = explode(', ', $bookingStr);
            $bookedSeats = array_merge($bookedSeats, $arr);
        }

        return view('frontend.booking_seats', compact('showtime', 'seatsByRow', 'bookedSeats'));
    }

    // Hàm nhận dữ liệu ghế và hiển thị trang Thanh toán
    public function checkout(Request $request)
    {
        $showtime = Showtime::with(['movie', 'cinema', 'room'])->findOrFail($request->showtime_id);
        
        $seats = $request->seats;
        $totalPrice = $request->total_price;

        // --- Lấy danh sách Combo đang bán truyền ra quầy thu ngân ---
        $combos = DB::table('combos')->where('status', 1)->get();

        return view('frontend.checkout', compact('showtime', 'seats', 'totalPrice', 'combos'));
    }

    // Hàm nhận dữ liệu từ Form Checkout và Lưu vào Database
    public function storeBooking(Request $request)
    {
        // --- ĐÃ THÊM: CHẶN LỖI BỎ TRỐNG THÔNG TIN TỪ GỐC RỄ 👇 ---
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
        ]);

        // 1. Lưu đơn hàng vào Database
        $booking = \App\Models\Booking::create([
            'showtime_id' => $request->showtime_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'seats' => $request->seats,
            'combos' => $request->combos, 
            'total_price' => $request->total_price,
            'payment_method' => $request->payment_method,
        ]);

        // 2. GỌI NGƯỜI ĐƯA THƯ: Gửi email vé tới địa chỉ khách vừa nhập
        // Vì đang ở môi trường test (local), vé sẽ được in ra file laravel.log
        Mail::to($request->customer_email)->send(new TicketBookingMail($booking));

        // 3. Chuyển hướng sang trang Khoe Vé kèm thông báo
        return redirect()->route('booking.success', $booking->id)
                         ->with('success', 'Thanh toán thành công! Vé đã được gửi tới email của bạn.');
    }

    // Hàm hiển thị trang Đặt vé thành công
    public function success($id)
    {
        $booking = \App\Models\Booking::with(['showtime.movie', 'showtime.cinema', 'showtime.room'])->findOrFail($id);
        
        return view('frontend.booking_success', compact('booking'));
    }

    // Hàm hiển thị Lịch sử đặt vé của khách hàng
    public function history()
    {
        $bookings = \App\Models\Booking::with(['showtime.movie', 'showtime.cinema', 'showtime.room'])
            ->where('customer_email', Auth::user()->email)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('frontend.my_tickets', compact('bookings'));
    }
}