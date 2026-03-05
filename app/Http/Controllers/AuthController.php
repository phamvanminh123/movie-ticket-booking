<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// DÀN THƯ VIỆN MỚI THÊM ĐỂ LÀM QUÊN MẬT KHẨU 👇
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    // Mở trang Đăng nhập
    public function showLogin() { 
        return view('frontend.login'); 
    }

    // Mở trang Đăng ký
    public function showRegister() { 
        return view('frontend.register'); 
    }

    // Xử lý Đăng ký
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        // Tạo user mới vào Database
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Mã hóa mật khẩu
        ]);

        // Đăng nhập luôn sau khi đăng ký thành công
        Auth::login($user);
        return redirect()->route('home');
    }

    // Xử lý Đăng nhập
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Kiểm tra đúng email và mật khẩu chưa
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        // Nếu sai thì báo lỗi
        return back()->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.']);
    }

    // Xử lý Đăng xuất
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    // ==========================================
    // --- KHU VỰC QUẢN LÝ TÀI KHOẢN CÁ NHÂN ---
    // ==========================================

    // Hiển thị trang Thông tin cá nhân
    public function profile()
    {
        return view('frontend.profile');
    }

    // Xử lý cập nhật Tên
    public function updateProfile(Request $request)
    {
        // Rào chắn bảo vệ: Bắt buộc phải nhập tên
        $request->validate([
            'name' => 'required|string|max:255',
        ], [
            'name.required' => 'Vui lòng không để trống họ tên.'
        ]);

        // DÒNG NÀY SẼ CHỮA BỆNH CHO VS CODE 👇
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        $user->name = $request->name;
        // Nếu sau này sếp thêm cột phone vào bảng users thì mở dòng dưới ra nhé:
        // $user->phone = $request->phone; 
        $user->save();

        return back()->with('success', 'Đã cập nhật thông tin cá nhân thành công!');
    }

    // Xử lý Đổi mật khẩu
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed', // Yêu cầu nhập lại mật khẩu khớp nhau
        ], [
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'new_password.confirmed' => 'Mật khẩu nhập lại không khớp.'
        ]);

        // DÒNG NÀY SẼ CHỮA BỆNH CHO VS CODE 👇
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Kiểm tra xem mật khẩu cũ sếp nhập có đúng không
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Mật khẩu hiện tại không đúng!');
        }

        // Đổi sang mật khẩu mới và lưu lại
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Đổi mật khẩu thành công! Hãy nhớ mật khẩu mới nhé.');
    }

    // ==========================================
    // --- KHU VỰC QUÊN MẬT KHẨU ---
    // ==========================================

    // 1. Hiển thị form nhập email
    public function showForgotPassword() {
        return view('frontend.forgot-password');
    }

    // 2. Xử lý gửi link vào email
    public function sendResetLink(Request $request) {
        $request->validate(['email' => 'required|email|exists:users,email'], [
            'email.exists' => 'Email này chưa được đăng ký trong hệ thống!'
        ]);

        $token = Str::random(64);

        // Lưu token vào bảng (Laravel 10+ dùng password_reset_tokens)
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        // Gửi giao diện email
        Mail::send('emails.reset-password', ['token' => $token, 'email' => $request->email], function($message) use($request){
            $message->to($request->email);
            $message->subject('Khôi phục mật khẩu - CINE TICKET');
        });

        return back()->with('success', 'Chúng tôi đã gửi link đặt lại mật khẩu vào email của bạn. Vui lòng kiểm tra hộp thư!');
    }

    // 3. Hiển thị form đặt mật khẩu mới (Khi khách bấm vào link trong email)
    public function showResetPassword($token, Request $request) {
        return view('frontend.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    // 4. Xử lý lưu mật khẩu mới
    public function submitResetPassword(Request $request) {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
            'token' => 'required'
        ]);

        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$resetRecord) {
            return back()->with('error', 'Đường dẫn lấy lại mật khẩu không hợp lệ hoặc đã hết hạn.');
        }

        /** @var \App\Models\User $user */
        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Đổi xong thì xóa token đi để không dùng lại được nữa
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập.');
    }
}