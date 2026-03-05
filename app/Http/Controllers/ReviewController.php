<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $movieId)
    {
        // Kiểm tra dữ liệu
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000'
        ]);

        // Lưu vào Database
        Review::create([
            'movie_id' => $movieId,
            'user_id' => Auth::id(), // Lấy ID của người đang đăng nhập
            'rating' => $request->rating,
            'comment' => $request->comment
        ]);

        return back()->with('success', 'Cảm ơn bạn đã để lại đánh giá!');
    }
}