<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Showtime extends Model
{
    protected $fillable = [
        'movie_id', 'cinema_id', 'room_id', 'date', 'start_time', 'end_time', 'ticket_price'
    ];

    // Các mối quan hệ để dễ dàng lấy dữ liệu
    public function movie() { return $this->belongsTo(Movie::class); }
    public function cinema() { return $this->belongsTo(Cinema::class); }
    public function room() { return $this->belongsTo(Room::class); }
}