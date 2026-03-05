<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Movie;
use App\Models\Showtime;

class AdminController extends Controller
{
    // Hàm hiển thị trang Tổng quan
    public function dashboard()
    {
        // Tính toán các con số thống kê
        $totalRevenue = Booking::sum('total_price'); // Tổng tiền thu được
        $totalTickets = Booking::count(); // Tổng số vé đã bán
        $totalMovies = Movie::count(); // Tổng số phim trong hệ thống
        $totalShowtimes = Showtime::count(); // Tổng số suất chiếu đã tạo

        // Lấy 5 đơn hàng mới nhất cho sếp xem nhanh
        $recentBookings = Booking::with('showtime.movie')
                                ->orderBy('created_at', 'desc')
                                ->take(5)
                                ->get();

        return view('admin.dashboard', compact('totalRevenue', 'totalTickets', 'totalMovies', 'totalShowtimes', 'recentBookings'));
    }
}