<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['showtime_id', 'customer_name', 'customer_phone', 'customer_email', 'seats', 'total_price', 'payment_method'];
    
    // Móc nối với suất chiếu để lấy tên phim, rạp...
    public function showtime() { return $this->belongsTo(Showtime::class); }
}