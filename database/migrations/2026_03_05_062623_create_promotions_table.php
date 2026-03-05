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
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Tiêu đề khuyến mãi
            $table->string('image')->nullable(); // Ảnh banner
            $table->text('description')->nullable(); // Mô tả chi tiết
            $table->string('code')->nullable(); // Mã giảm giá (nếu có)
            $table->string('end_date')->nullable(); // Ngày kết thúc
            $table->boolean('status')->default(1); // Trạng thái: 1 là Đang chạy, 0 là Đã ẩn
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
