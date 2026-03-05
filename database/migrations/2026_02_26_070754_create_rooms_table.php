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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            // Cột này cực kỳ quan trọng: Nó liên kết phòng này thuộc về rạp (cinema) nào
            $table->foreignId('cinema_id')->constrained('cinemas')->onDelete('cascade'); 
            
            $table->string('name'); // Tên phòng chiếu (VD: Cinema 1)
            $table->string('room_type')->default('Tiêu chuẩn'); // Loại phòng (Tiêu chuẩn, IMAX, GOLD CLASS...)
            $table->integer('total_rows'); // Số hàng (VD: 14)
            $table->integer('total_columns'); // Số cột (VD: 16)
            $table->integer('total_seats')->default(0); // Tổng số ghế (Sẽ tự tính sau)
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
