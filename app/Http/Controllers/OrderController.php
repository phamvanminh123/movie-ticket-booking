<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking; // Gọi Model Booking (Vé) ra làm việc

class OrderController extends Controller
{
    // Hàm hiển thị toàn bộ danh sách vé đã bán cho Admin
    public function index()
    {
        // Lấy tất cả vé, kèm theo thông tin Phim, Rạp, Phòng. Sắp xếp vé mới mua lên trên cùng.
        $bookings = Booking::with(['showtime.movie', 'showtime.cinema', 'showtime.room'])
                           ->orderBy('created_at', 'desc')
                           ->get();

        return view('admin.bookings.index', compact('bookings'));
    }
}