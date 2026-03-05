<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cinema; // Gọi Model Rạp ra

class CinemaController extends Controller
{
    // 1. Hiển thị danh sách các rạp
    public function index()
    {
        $cinemas = Cinema::with('rooms')->orderBy('created_at', 'desc')->get();
        return view('admin.cinemas.index', compact('cinemas'));
    }

    // 2. Mở form thêm rạp mới
    public function create()
    {
        return view('admin.cinemas.create');
    }

    // 3. Nhận dữ liệu và lưu rạp mới vào Database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
        ]);

        Cinema::create([
            'name' => $request->name,
            'address' => $request->address,
            'city' => $request->city, 
        ]);

        return redirect()->route('admin.cinemas.index')->with('success', 'Chúc mừng! Đã khai trương chi nhánh Rạp mới!');
    }

    // 4. Mở trang Quản lý Rạp (Hiển thị chi tiết Rạp và danh sách Phòng)
    public function edit($id)
    {
        $cinema = Cinema::with('rooms')->findOrFail($id);
        return view('admin.cinemas.edit', compact('cinema'));
    }

    // 5. Thêm phòng chiếu mới vào Rạp
    public function storeRoom(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'total_rows' => 'required|integer|min:1|max:26', 
            'total_columns' => 'required|integer|min:1'
        ]);

        $cinema = Cinema::findOrFail($id);
        
        $cinema->rooms()->create([
            'name' => $request->name,
            'type' => $request->type ?? '2D',
            'total_rows' => $request->total_rows,       
            'total_columns' => $request->total_columns  
        ]);

        return back()->with('success', 'Đã xây thêm phòng chiếu mới thành công!');
    }

    // 6. Mở Bản đồ ghế của phòng (ĐÃ THÊM LỆNH ÉP SẮP XẾP CHUẨN 👇)
    public function showSeats($id)
    {
        // Ép Database lấy ghế ra phải xếp theo Hàng (A->Z) và Số cột (1->100)
        $room = \App\Models\Room::with(['seats' => function($query) {
            $query->orderBy('row', 'asc')->orderBy('column', 'asc');
        }])->findOrFail($id);
        
        // THUẬT TOÁN TỰ ĐỘNG LẮP GHẾ
        if ($room->seats->count() == 0) {
            
            $alphabet = range('A', 'Z');
            $rows = array_slice($alphabet, 0, $room->total_rows); 

            foreach ($rows as $row) {
                for ($i = 1; $i <= $room->total_columns; $i++) { 
                    \App\Models\Seat::create([
                        'room_id' => $room->id,
                        'row' => $row,
                        'column' => $i,                 
                        'seat_name' => $row . $i,       
                        'seat_type' => 'standard',      
                        'is_active' => 1                
                    ]);
                }
            }
            // Tải lại dữ liệu và ép sắp xếp lần nữa cho chắc cốp
            $room->load(['seats' => function($query) {
                $query->orderBy('row', 'asc')->orderBy('column', 'asc');
            }]);
        }

        // Nhóm ghế theo hàng để hiển thị
        $seatsByRow = $room->seats->groupBy('row');

        return view('admin.rooms.seats', compact('room', 'seatsByRow'));
    }

    // 7. Cập nhật ghế
    public function updateSeat(Request $request, $id)
    {
        return back()->with('success', 'Tính năng cập nhật ghế đang được nâng cấp!');
    }
}