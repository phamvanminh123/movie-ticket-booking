<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CountryController extends Controller
{
    public function index()
    {
        $countries = DB::table('countries')->orderBy('id', 'desc')->get();
        return view('admin.countries.index', compact('countries'));
    }

    public function create()
    {
        return view('admin.countries.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,name',
        ]);

        DB::table('countries')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.countries.index')->with('success', 'Đã thêm Quốc gia thành công!');
    }

    public function edit($id)
    {
        $country = DB::table('countries')->where('id', $id)->first();
        if (!$country) return redirect()->route('admin.countries.index')->with('error', 'Không tìm thấy!');
        
        return view('admin.countries.edit', compact('country'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:countries,name,'.$id,
        ]);

        DB::table('countries')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.countries.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        DB::table('countries')->where('id', $id)->delete();
        return redirect()->route('admin.countries.index')->with('success', 'Đã xóa Quốc gia khỏi hệ thống!');
    }
}