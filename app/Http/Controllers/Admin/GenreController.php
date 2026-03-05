<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Dùng Query Builder cho nhanh nếu chưa có Model

class GenreController extends Controller
{
    // Hiển thị danh sách Thể loại
    public function index()
    {
        // Tạm dùng DB giả định bảng tên là 'genres' (có cột id, name, description)
        $genres = DB::table('genres')->orderBy('id', 'desc')->get();
        return view('admin.genres.index', compact('genres'));
    }

    // Mở form Thêm mới
    public function create()
    {
        return view('admin.genres.create');
    }

    // Xử lý lưu Thể loại mới
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:genres,name',
        ], [
            'name.required' => 'Tên thể loại không được để trống.',
            'name.unique' => 'Tên thể loại này đã tồn tại.'
        ]);

        DB::table('genres')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.genres.index')->with('success', 'Thêm thể loại thành công!');
    }

    // Mở form Sửa
    public function edit($id)
    {
        $genre = DB::table('genres')->where('id', $id)->first();
        if (!$genre) return redirect()->route('admin.genres.index')->with('error', 'Không tìm thấy thể loại!');
        
        return view('admin.genres.edit', compact('genre'));
    }

    // Xử lý Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:genres,name,'.$id,
        ]);

        DB::table('genres')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.genres.index')->with('success', 'Cập nhật thành công!');
    }

    // Xử lý Xóa
    public function destroy($id)
    {
        DB::table('genres')->where('id', $id)->delete();
        return redirect()->route('admin.genres.index')->with('success', 'Đã xóa thể loại!');
    }
}