<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use Illuminate\Support\Facades\DB; 

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::orderBy('created_at', 'desc')->get();
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        $genres = DB::table('genres')->orderBy('name', 'asc')->get();
        // --- LẤY DANH SÁCH QUỐC GIA TRUYỀN SANG FORM 👇 ---
        $countries = DB::table('countries')->orderBy('name', 'asc')->get();
        
        return view('admin.movies.create', compact('genres', 'countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240', 
        ]);

        $movie = new Movie();
        $movie->name = $request->name;                 
        $movie->duration = $request->duration;         
        $movie->description = $request->description;   
        
        $movie->genre_id = $request->genre_id;         
        // --- LƯU ID QUỐC GIA VÀO DATABASE 👇 ---
        $movie->country_id = $request->country_id;     
        
        $movie->director = $request->director;         
        $movie->cast = $request->cast;                 
        $movie->release_date = $request->release_date; 
        $movie->trailer = $request->trailer;           
        $movie->language = $request->language;         
        $movie->status = $request->status ?? 1;        

        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/movies'), $filename);
            $movie->poster = 'uploads/movies/' . $filename; 
        }

        $movie->save();
        return redirect()->route('admin.movies.index')->with('success', 'Thêm phim thành công rực rỡ!');
    }
    
    public function edit($id)
    {
        $movie = Movie::findOrFail($id);
        $genres = DB::table('genres')->orderBy('name', 'asc')->get();
        // --- LẤY QUỐC GIA CHO FORM SỬA 👇 ---
        $countries = DB::table('countries')->orderBy('name', 'asc')->get();
        
        return view('admin.movies.edit', compact('movie', 'genres', 'countries'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240', 
        ]);

        $movie = Movie::findOrFail($id);
        $movie->name = $request->name;
        $movie->duration = $request->duration;
        $movie->description = $request->description;
        
        $movie->genre_id = $request->genre_id;
        // --- CẬP NHẬT ID QUỐC GIA 👇 ---
        $movie->country_id = $request->country_id;
        
        $movie->director = $request->director;
        $movie->cast = $request->cast;
        $movie->release_date = $request->release_date;
        $movie->trailer = $request->trailer;
        $movie->language = $request->language;
        $movie->status = $request->status ?? 1;

        if ($request->hasFile('poster')) {
            $file = $request->file('poster');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/movies'), $filename);
            $movie->poster = 'uploads/movies/' . $filename; 
        }

        $movie->save();
        return redirect()->route('admin.movies.index')->with('success', 'Đã cập nhật thông tin phim!');
    }

    public function destroy($id)
    {
        $movie = Movie::findOrFail($id);
        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Đã xóa phim khỏi hệ thống!');
    }
}