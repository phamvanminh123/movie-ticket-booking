<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['movie_id', 'user_id', 'rating', 'comment'];

    // Móc nối để biết User nào viết bình luận này
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}