<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cinema extends Model
{
    use HasFactory;

    // Cho phép lưu các cột này vào Database
    protected $fillable = ['name', 'city', 'address'];

    // KHAI BÁO MỐI QUAN HỆ: 1 Cụm Rạp (Cinema) sẽ có nhiều Phòng chiếu (Room)
    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}