<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Promotion;
use Illuminate\Support\Facades\File;

class PromotionController extends Controller
{
    // 1. Hiển thị danh sách khuyến mãi
    public function index()
    {
        $promotions = Promotion::orderBy('created_at', 'desc')->get();
        return view('admin.promotions.index', compact('promotions'));
    }

    // 2. Form thêm mới
    public function create()
    {
        return view('admin.promotions.create');
    }

    // 3. Xử lý lưu vào Database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            // ĐÃ SỬA: Tăng max dung lượng lên 20MB (20480) cho sếp up tẹt ga 👇
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480', 
        ]);

        $data = $request->all();

        // Xử lý upload ảnh
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/promotions'), $filename);
            $data['image'] = 'uploads/promotions/' . $filename;
        }

        Promotion::create($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Thêm khuyến mãi thành công!');
    }

    // 4. Form sửa
    public function edit($id)
    {
        $promotion = Promotion::findOrFail($id);
        return view('admin.promotions.edit', compact('promotion'));
    }

    // 5. Cập nhật vào Database
    public function update(Request $request, $id)
    {
        $promotion = Promotion::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            // ĐÃ SỬA: Tăng max dung lượng lên 20MB (20480) 👇
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:20480',
        ]);

        $data = $request->all();

        // Xử lý nếu sếp up ảnh mới
        if ($request->hasFile('image')) {
            // Xóa ảnh cũ đi cho nhẹ server
            if ($promotion->image && File::exists(public_path($promotion->image))) {
                File::delete(public_path($promotion->image));
            }
            
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/promotions'), $filename);
            $data['image'] = 'uploads/promotions/' . $filename;
        }

        $promotion->update($data);

        return redirect()->route('admin.promotions.index')->with('success', 'Cập nhật thành công!');
    }

    // 6. Xóa khuyến mãi
    public function destroy($id)
    {
        $promotion = Promotion::findOrFail($id);
        
        // Xóa luôn ảnh trong thư mục
        if ($promotion->image && File::exists(public_path($promotion->image))) {
            File::delete(public_path($promotion->image));
        }
        
        $promotion->delete();

        return redirect()->route('admin.promotions.index')->with('success', 'Đã xóa khuyến mãi!');
    }
}