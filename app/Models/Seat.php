<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = [
        'room_id', 'row', 'column', 'seat_name', 'seat_type', 'is_active'
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
        
    }
    
}