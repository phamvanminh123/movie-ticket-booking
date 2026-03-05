<?php

use Illuminate\Support\Facades\Route;

// --- IMPORT CÁC CONTROLLER ---
use App\Http\Controllers\HomeController; 
use App\Http\Controllers\BookingController; 
use App\Http\Controllers\OrderController; 
use App\Http\Controllers\AuthController; 
use App\Http\Controllers\ReviewController; 

// Import các Controller trong thư mục Admin
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\Admin\UserController; 
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ComboController;
// Nếu Movie, Cinema, Showtime nằm ngoài thư mục Admin thì để nguyên, 
// nếu nằm trong thư mục Admin sếp nhớ thêm \Admin\ vào nhé!
use App\Http\Controllers\MovieController; 
use App\Http\Controllers\CinemaController; 
use App\Http\Controllers\ShowtimeController;

// --- TRANG CHỦ CHO KHÁCH HÀNG ---
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/movie/{id}', [HomeController::class, 'show'])->name('movie.details');

// --- HỆ THỐNG RẠP ---
Route::get('/cinemas', [HomeController::class, 'cinemas'])->name('cinemas.index');
Route::get('/cinemas/{id}', [HomeController::class, 'cinemaDetails'])->name('cinemas.details');

// --- TRANG KHUYẾN MÃI ---
Route::get('/promotions', [HomeController::class, 'promotions'])->name('promotions');

// --- TRANG HỖ TRỢ / LIÊN HỆ ---
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// --- QUÁ TRÌNH ĐẶT VÉ ---
Route::get('/booking/showtime/{id}', [BookingController::class, 'seats'])->name('booking.seats');
Route::post('/booking/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
Route::post('/booking/store', [BookingController::class, 'storeBooking'])->name('booking.store');
Route::get('/booking/success/{id}', [BookingController::class, 'success'])->name('booking.success');

// --- LƯU ĐÁNH GIÁ BÌNH LUẬN ---
Route::post('/movie/{id}/review', [ReviewController::class, 'store'])->name('reviews.store')->middleware('auth');

// --- TÍNH NĂNG ĐĂNG NHẬP / ĐĂNG KÝ ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- TRANG LỊCH SỬ ĐẶT VÉ ---
Route::get('/my-tickets', [BookingController::class, 'history'])->middleware('auth')->name('user.tickets');

// --- QUẢN LÝ TÀI KHOẢN CÁ NHÂN ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/profile/change-password', [AuthController::class, 'changePassword'])->name('user.password.update');
});

// --- QUÊN MẬT KHẨU ---
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'submitResetPassword'])->name('password.update');


// --- KHU VỰC DÀNH CHO ADMIN ---
Route::prefix('admin')->group(function () {
    // Dashboard (Trang chủ Admin)
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Quản lý Đơn hàng
    Route::get('/bookings', [OrderController::class, 'index'])->name('admin.bookings.index');
    
    // Quản lý Người dùng
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{id}/role', [UserController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    
    // Quản lý Phim
    Route::get('/movies', [MovieController::class, 'index'])->name('admin.movies.index'); 
    Route::get('/movies/create', [MovieController::class, 'create'])->name('admin.movies.create');
    Route::post('/movies/store', [MovieController::class, 'store'])->name('admin.movies.store');
    Route::get('/movies/{id}/edit', [MovieController::class, 'edit'])->name('admin.movies.edit');
    Route::post('/movies/{id}/update', [MovieController::class, 'update'])->name('admin.movies.update');
    Route::get('/movies/{id}/delete', [MovieController::class, 'destroy'])->name('admin.movies.destroy');

    // Quản lý Rạp chiếu
    Route::get('/cinemas', [CinemaController::class, 'index'])->name('admin.cinemas.index'); 
    Route::get('/cinemas/create', [CinemaController::class, 'create'])->name('admin.cinemas.create');
    Route::post('/cinemas/store', [CinemaController::class, 'store'])->name('admin.cinemas.store');
    Route::get('/cinemas/{id}/edit', [CinemaController::class, 'edit'])->name('admin.cinemas.edit');
    Route::post('/cinemas/{id}/update', [CinemaController::class, 'update'])->name('admin.cinemas.update');

    // Quản lý phòng chiếu & Ghế
    Route::post('/cinemas/{id}/rooms', [CinemaController::class, 'storeRoom'])->name('admin.cinemas.storeRoom');
    Route::get('/rooms/{id}/seats', [CinemaController::class, 'showSeats'])->name('admin.rooms.seats');
    Route::post('/seats/{id}/update', [CinemaController::class, 'updateSeat'])->name('admin.seats.update');

    // Quản lý Lịch chiếu
    Route::get('/showtimes', [ShowtimeController::class, 'index'])->name('admin.showtimes.index');
    Route::get('/showtimes/create', [ShowtimeController::class, 'create'])->name('admin.showtimes.create');
    Route::post('/showtimes/store', [ShowtimeController::class, 'store'])->name('admin.showtimes.store');
    Route::get('/showtimes/{id}/edit', [ShowtimeController::class, 'edit'])->name('admin.showtimes.edit'); 
    Route::post('/showtimes/{id}/update', [ShowtimeController::class, 'update'])->name('admin.showtimes.update');
    Route::delete('/showtimes/{id}', [ShowtimeController::class, 'destroy'])->name('admin.showtimes.destroy');

    // Quản lý Thể loại
    Route::get('/genres', [GenreController::class, 'index'])->name('admin.genres.index'); 
    Route::get('/genres/create', [GenreController::class, 'create'])->name('admin.genres.create');
    Route::post('/genres/store', [GenreController::class, 'store'])->name('admin.genres.store');
    Route::get('/genres/{id}/edit', [GenreController::class, 'edit'])->name('admin.genres.edit');
    Route::post('/genres/{id}/update', [GenreController::class, 'update'])->name('admin.genres.update');
    Route::get('/genres/{id}/delete', [GenreController::class, 'destroy'])->name('admin.genres.destroy');

    // Quản lý Quốc gia
    Route::get('/countries', [CountryController::class, 'index'])->name('admin.countries.index'); 
    Route::get('/countries/create', [CountryController::class, 'create'])->name('admin.countries.create');
    Route::post('/countries/store', [CountryController::class, 'store'])->name('admin.countries.store');
    Route::get('/countries/{id}/edit', [CountryController::class, 'edit'])->name('admin.countries.edit');
    Route::post('/countries/{id}/update', [CountryController::class, 'update'])->name('admin.countries.update');
    Route::get('/countries/{id}/delete', [CountryController::class, 'destroy'])->name('admin.countries.destroy');

    // Quản lý Combo bắp nước
    Route::get('/combos', [ComboController::class, 'index'])->name('admin.combos.index'); 
    Route::get('/combos/create', [ComboController::class, 'create'])->name('admin.combos.create');
    Route::post('/combos/store', [ComboController::class, 'store'])->name('admin.combos.store');
    Route::get('/combos/{id}/edit', [ComboController::class, 'edit'])->name('admin.combos.edit');
    Route::post('/combos/{id}/update', [ComboController::class, 'update'])->name('admin.combos.update');
    Route::get('/combos/{id}/delete', [ComboController::class, 'destroy'])->name('admin.combos.destroy');

    // Quản lý Khuyến mãi
    Route::get('/promotions', [PromotionController::class, 'index'])->name('admin.promotions.index'); 
    Route::get('/promotions/create', [PromotionController::class, 'create'])->name('admin.promotions.create');
    Route::post('/promotions/store', [PromotionController::class, 'store'])->name('admin.promotions.store');
    Route::get('/promotions/{id}/edit', [PromotionController::class, 'edit'])->name('admin.promotions.edit');
    Route::post('/promotions/{id}/update', [PromotionController::class, 'update'])->name('admin.promotions.update');
    Route::get('/promotions/{id}/delete', [PromotionController::class, 'destroy'])->name('admin.promotions.destroy');

    // Quản lý Bình luận
    Route::get('/reviews', [\App\Http\Controllers\Admin\ReviewController::class, 'index'])->name('admin.reviews.index');
    Route::delete('/reviews/{id}', [\App\Http\Controllers\Admin\ReviewController::class, 'destroy'])->name('admin.reviews.destroy');
});