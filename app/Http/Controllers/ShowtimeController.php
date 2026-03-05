<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Showtime;
use App\Models\Movie;
use App\Models\Cinema;
use App\Models\Room;
use Carbon\Carbon;

class ShowtimeController extends Controller
{
    // 1. Hiển thị danh sách lịch chiếu
    public function index()
    {
        $showtimes = Showtime::with(['movie', 'cinema', 'room'])->orderBy('date', 'desc')->get();
        return view('admin.showtimes.index', compact('showtimes'));
    }
    // 2. Mở form tạo lịch chiếu
    public function create()
    {
        $movies = Movie::all();
        $cinemas = Cinema::all();
        $rooms = Room::all(); // <-- Bổ sung dòng này để lấy dữ liệu phòng
        
        return view('admin.showtimes.create', compact('movies', 'cinemas', 'rooms'));
    }
    // 3. Lưu lịch chiếu mới vào Database
    public function store(Request $request)
    {
        // Thêm validate để bắt lỗi nếu quên nhập thông tin
        $request->validate([
            'movie_id' => 'required',
            'cinema_id' => 'required',
            'room_id' => 'required',
            'date' => 'required|date',
            'start_time' => 'required',
            'ticket_price' => 'required|numeric'
        ]);

        $movie = Movie::findOrFail($request->movie_id);
        $startTime = Carbon::parse($request->start_time);
        
        // "Bảo hiểm": Nếu bảng Phim không có cột thời lượng (duration), tự cho mặc định là 120 phút
        $duration = $movie->duration ?? 120; 
        $endTime = $startTime->copy()->addMinutes($duration);

        Showtime::create([
            'movie_id' => $request->movie_id,
            'cinema_id' => $request->cinema_id,
            'room_id' => $request->room_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $endTime->format('H:i'),
            'ticket_price' => $request->ticket_price,
        ]);

        return redirect()->route('admin.showtimes.index')->with('success', 'Tạo lịch chiếu thành công!');
    }

    // 4. Mở form sửa lịch chiếu (Hàm mới bổ sung)
    public function edit($id)
    {
        $showtime = Showtime::findOrFail($id);
        $movies = Movie::all();
        $cinemas = Cinema::all();
        // Chỉ lấy các phòng thuộc rạp của suất chiếu này
        $rooms = Room::where('cinema_id', $showtime->cinema_id)->get(); 

        return view('admin.showtimes.edit', compact('showtime', 'movies', 'cinemas', 'rooms'));
    }

    // 5. Lưu cập nhật lịch chiếu (Hàm mới bổ sung)
    public function update(Request $request, $id)
    {
        $showtime = Showtime::findOrFail($id);
        
        $movie = Movie::findOrFail($request->movie_id);
        $startTime = Carbon::parse($request->start_time);
        $duration = $movie->duration ?? 120; 
        $endTime = $startTime->copy()->addMinutes($duration);

        $showtime->update([
            'movie_id' => $request->movie_id,
            'cinema_id' => $request->cinema_id,
            'room_id' => $request->room_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $endTime->format('H:i'),
            'ticket_price' => $request->ticket_price,
        ]);

        return redirect()->route('admin.showtimes.index')->with('success', 'Cập nhật lịch chiếu thành công!');
    }

    // 6. Xóa lịch chiếu (Hàm mới bổ sung)
    public function destroy($id)
    {
        $showtime = Showtime::findOrFail($id);
        $showtime->delete();
        return redirect()->back()->with('success', 'Đã xóa lịch chiếu!');
    }
}