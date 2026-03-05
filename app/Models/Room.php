<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    // ĐÃ THÊM 'total_rows' VÀ 'total_columns' VÀO ĐÂY 👇
    protected $fillable = ['cinema_id', 'name', 'type', 'total_rows', 'total_columns'];

    public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }
    // 1 Phòng chiếu sẽ có nhiều Ghế ngồi (Seat)
    public function seats()
    {
        return $this->hasMany(Seat::class);
    }
}