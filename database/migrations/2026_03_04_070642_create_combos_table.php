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
        Schema::create('combos', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tên combo (VD: Combo Solo, Combo Couple)
            $table->text('description')->nullable(); // Chi tiết (VD: 1 Bắp lớn + 2 Nước ngọt)
            $table->integer('price'); // Giá tiền (VD: 85000)
            $table->string('image')->nullable(); // Ảnh minh họa combo
            $table->boolean('status')->default(1); // Tình trạng (1: Đang bán, 0: Hết hàng)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('combos');
    }
};
