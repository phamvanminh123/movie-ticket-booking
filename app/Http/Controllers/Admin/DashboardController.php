<?php

namespace App\Http\Controllers\Admin; // Namespace chuẩn không cần chỉnh

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Showtime;
use App\Models\Booking; // Hoặc Order tùy vào tên Model lưu vé của sếp

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Lấy các con số tổng quát
        $totalMovies = Movie::count();
        $totalCinemas = Cinema::count();
        $totalShowtimes = Showtime::count();
        
        // Tính tổng doanh thu từ các đơn hàng thành công
        $totalRevenue = Booking::sum('total_price') ?? 0;

        // 2. Chuẩn bị dữ liệu cho biểu đồ 7 ngày qua
        $days = [];
        $revenues = [];

        for ($i = 6; $i >= 0; $i--) {
            // Lấy ngày (định dạng ngày/tháng để hiển thị biểu đồ)
            $dateLabel = now()->subDays($i)->format('d/m');
            $days[] = $dateLabel;

            // Lấy ngày (định dạng Y-m-d để truy vấn Database)
            $fullDate = now()->subDays($i)->format('Y-m-d');
            
            // Tính tổng tiền vé bán được trong ngày đó
            $dailyRevenue = Booking::whereDate('created_at', $fullDate)->sum('total_price') ?? 0;
            $revenues[] = $dailyRevenue;
        }

        // 3. Trả về view kèm dữ liệu
        return view('admin.dashboard', compact(
            'totalMovies', 
            'totalCinemas', 
            'totalShowtimes', 
            'totalRevenue', 
            'days', 
            'revenues'
        ));
    }
}