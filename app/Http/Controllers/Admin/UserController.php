<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // 1. Danh sách người dùng
    public function index()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    // 2. Cập nhật vai trò (Admin <-> User)
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Chống tự hạ cấp chính mình
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Sếp không thể tự đổi vai trò của chính mình!');
        }

        $user->role = $request->role;
        $user->save();

        return back()->with('success', 'Đã cập nhật quyền hạn cho ' . $user->name);
    }

    // 3. Xóa người dùng
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if (auth()->id() == $user->id) {
            return back()->with('error', 'Sếp không thể tự xóa chính mình đâu!');
        }

        $user->delete();
        return back()->with('success', 'Đã xóa tài khoản người dùng thành công!');
    }
}