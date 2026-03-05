<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    // Hiển thị danh sách tất cả bình luận
    public function index()
    {
        // Lấy bình luận kèm theo thông tin Người dùng và Phim, xếp mới nhất lên đầu
        $reviews = Review::with(['user', 'movie'])->orderBy('created_at', 'desc')->get();
        return view('admin.reviews.index', compact('reviews'));
    }

    // Xóa bình luận (Trảm)
    public function destroy($id)
    {
        Review::findOrFail($id)->delete();
        return back()->with('success', 'Đã xóa bình luận vi phạm thành công!');
    }
}