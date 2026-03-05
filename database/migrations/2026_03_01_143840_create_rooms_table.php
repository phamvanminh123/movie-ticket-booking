<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Kiểm tra: NẾU CHƯA CÓ bảng 'rooms' thì mới tạo mới
        if (!Schema::hasTable('rooms')) {
            Schema::create('rooms', function (Blueprint $table) {
                $table->id();
                $table->foreignId('cinema_id')->constrained('cinemas')->onDelete('cascade');
                $table->string('name');
                $table->string('type')->default('2D');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('rooms');
    }
};