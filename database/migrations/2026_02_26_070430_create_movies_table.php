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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            
            // Các cột thông tin cơ bản
            $table->string('name'); // Tên phim
            $table->string('english_name')->nullable(); // Tên phim (tiếng anh)
            $table->string('trailer_url')->nullable(); // Link Trailer Youtube
            $table->text('description')->nullable(); // Mô tả phim
            
            // Các thông số phân loại
            $table->string('format')->default('2D'); // Hình thức chiếu (2D, 3D, IMAX)
            $table->string('subtitle')->default('Phụ đề'); // Hình thức dịch (Phụ đề, Thuyết minh)
            $table->string('age_restriction')->nullable(); // Độ tuổi xem phim (T13, T16, T18)
            $table->string('country')->nullable(); // Quốc gia sản xuất
            
            // Thời gian và trạng thái
            $table->date('release_date')->nullable(); // Ngày chiếu
            $table->integer('release_year')->nullable(); // Năm phát hành
            $table->integer('duration')->nullable(); // Thời lượng phim (phút)
            $table->string('status')->default('Nháp'); // Trạng thái (Nháp, Công khai)
            
            // Ảnh đại diện của phim
            $table->string('poster_image')->nullable(); // Đường dẫn lưu ảnh poster
            
            // Tạm thời lưu dạng chuỗi văn bản cho Đạo diễn, Diễn viên, Thể loại cho nhẹ (sau này hệ thống lớn có thể tách bảng sau)
            $table->string('genres')->nullable(); // Thể loại
            $table->string('directors')->nullable(); // Đạo diễn
            $table->text('actors')->nullable(); // Diễn viên
            
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
