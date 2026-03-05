<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            // Liên kết: Ghế này thuộc về Phòng chiếu nào?
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            
            $table->string('row'); // Hàng ghế (VD: A, B, C...)
            $table->integer('column'); // Cột ghế (VD: 1, 2, 3...)
            $table->string('seat_name'); // Tên ghế gộp lại (VD: A1, B5...)
            
            // Loại ghế: regular (Thường), vip (VIP), couple (Ghế đôi)
            $table->string('seat_type')->default('regular'); 
            
            // Trạng thái ghế: 1 là hoạt động bình thường, 0 là ghế hỏng/bảo trì
            $table->boolean('is_active')->default(true); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
