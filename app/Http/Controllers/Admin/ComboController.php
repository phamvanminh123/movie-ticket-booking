<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComboController extends Controller
{
    public function index()
    {
        $combos = DB::table('combos')->orderBy('id', 'desc')->get();
        return view('admin.combos.index', compact('combos'));
    }

    public function create()
    {
        return view('admin.combos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120', // Ảnh tối đa 5MB
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/combos'), $filename);
            $imagePath = 'uploads/combos/' . $filename;
        }

        DB::table('combos')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'status' => $request->status ?? 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.combos.index')->with('success', 'Thêm Combo Bắp Nước thành công!');
    }

    public function edit($id)
    {
        $combo = DB::table('combos')->where('id', $id)->first();
        if (!$combo) return redirect()->route('admin.combos.index')->with('error', 'Không tìm thấy Combo!');
        
        return view('admin.combos.edit', compact('combo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $combo = DB::table('combos')->where('id', $id)->first();
        $imagePath = $combo->image; // Giữ nguyên ảnh cũ nếu không up ảnh mới

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/combos'), $filename);
            $imagePath = 'uploads/combos/' . $filename;
        }

        DB::table('combos')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'status' => $request->status ?? 1,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.combos.index')->with('success', 'Đã cập nhật Combo!');
    }

    public function destroy($id)
    {
        DB::table('combos')->where('id', $id)->delete();
        return redirect()->route('admin.combos.index')->with('success', 'Đã xóa Combo khỏi danh sách!');
    }
}