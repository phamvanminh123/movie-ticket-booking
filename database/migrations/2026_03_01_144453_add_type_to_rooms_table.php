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
        Schema::table('rooms', function (Blueprint $table) {
            // Kiểm tra nếu chưa có cột 'type' thì mới thêm vào
            if (!Schema::hasColumn('rooms', 'type')) {
                $table->string('type')->default('2D')->after('name');
            }
        });
    }

    public function down()
    {
        Schema::table('rooms', function (Blueprint $table) {
            if (Schema::hasColumn('rooms', 'type')) {
                $table->dropColumn('type');
            }
        });
    }
};
