<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
    {
        // Kiểm tra an toàn: Chưa có bảng seats thì mới tạo
        if (!Schema::hasTable('seats')) {
            Schema::create('seats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
                $table->string('row'); // Hàng ghế (A, B, C...)
                $table->integer('number'); // Số ghế (1, 2, 3...)
                $table->string('name'); // Tên ghế ghép lại (A1, A2...)
                $table->string('type')->default('standard'); // Loại ghế: standard, vip, couple
                $table->boolean('status')->default(1); // 1: Dùng tốt, 0: Ghế hỏng
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('seats');
    }
};
