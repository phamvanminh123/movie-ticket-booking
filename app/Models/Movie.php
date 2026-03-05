<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    // Cấp phép lưu tất cả các cột này
    protected $fillable = [
        'name', 'english_name', 'trailer_url', 'description',
        'format', 'subtitle', 'age_restriction', 'country',
        'release_date', 'release_year', 'duration', 'status',
        'poster_image', 'genres', 'directors', 'actors'
    ];
}