<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie; 
use Illuminate\Support\Facades\DB; 

class HomeController extends Controller
{
    // ==========================================
    // --- HÀM TRANG CHỦ & BỘ LỌC PHIM ---
    // ==========================================
    public function index(Request $request)
    {
        $genres = DB::table('genres')->get();
        $countries = DB::table('countries')->get();

        $search = $request->input('search');
        $genre_id = $request->input('genre_id');
        $country_id = $request->input('country_id');

        $bannerMovies = \App\Models\Movie::orderBy('created_at', 'desc')->take(3)->get();

        $query = \App\Models\Movie::query();

        if ($search) {
            $query->where('name', 'LIKE', "%{$search}%");
        }
        
        if ($genre_id) {
            $query->where('genre_id', $genre_id);
        }

        if ($country_id) {
            $query->where('country_id', $country_id);
        }

        $movies = $query->orderBy('created_at', 'desc')->get();

        return view('frontend.home', compact('movies', 'bannerMovies', 'genres', 'countries', 'search'));
    }

    // ==========================================
    // --- HÀM CHI TIẾT PHIM ---
    // ==========================================
    public function show($id)
    {
        $movie = Movie::findOrFail($id);
        
        $genreName = "Đang cập nhật";
        if ($movie->genre_id) {
            $genreInfo = DB::table('genres')->where('id', $movie->genre_id)->first();
            if ($genreInfo) $genreName = $genreInfo->name;
        }

        $countryName = "Đang cập nhật";
        if ($movie->country_id) {
            $countryInfo = DB::table('countries')->where('id', $movie->country_id)->first();
            if ($countryInfo) $countryName = $countryInfo->name;
        }
        
        $showtimes = \App\Models\Showtime::with(['cinema', 'room'])
            ->where('movie_id', $id)
            ->whereDate('date', '>=', date('Y-m-d')) 
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('date'); 

        return view('frontend.movie_details', compact('movie', 'showtimes', 'genreName', 'countryName'));
    }

    // ==========================================
    // --- HÀM HỆ THỐNG RẠP ---
    // ==========================================
    public function cinemas()
    {
        $cinemas = \App\Models\Cinema::all();
        return view('frontend.cinemas', compact('cinemas'));
    }

    public function cinemaDetails($id)
    {
        $cinema = \App\Models\Cinema::findOrFail($id);
        
        // Lấy tất cả suất chiếu của Rạp này từ hôm nay trở đi
        $showtimes = \App\Models\Showtime::with(['movie', 'room'])
            ->where('cinema_id', $id)
            ->whereDate('date', '>=', date('Y-m-d'))
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('date');

        return view('frontend.cinema_details', compact('cinema', 'showtimes'));
    }

    // ==========================================
    // --- TÍNH NĂNG KHUYẾN MÃI (ĐÃ ĐỘNG HÓA) ---
    // ==========================================
    public function promotions()
    {
        // Lấy các khuyến mãi đang có trạng thái = 1 (Đang chạy), xếp mới nhất lên đầu
        $promotions = \App\Models\Promotion::where('status', 1)->orderBy('created_at', 'desc')->get();

        return view('frontend.promotions', compact('promotions'));
    }

    // ==========================================
    // --- TÍNH NĂNG HỖ TRỢ KHÁCH HÀNG ---
    // ==========================================
    public function contact()
    {
        return view('frontend.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        return back()->with('success', 'Cảm ơn bạn đã liên hệ! Đội ngũ CINE TICKET sẽ kiểm tra và phản hồi sớm nhất qua email của bạn.');
    }
}