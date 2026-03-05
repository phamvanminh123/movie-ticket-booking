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
        Schema::table('cinemas', function (Blueprint $table) {
            // Kiểm tra chưa có thì mới thêm cột 'city'
            if (!Schema::hasColumn('cinemas', 'city')) {
                $table->string('city')->nullable()->after('name');
            }
        });
    }

    public function down()
    {
        Schema::table('cinemas', function (Blueprint $table) {
            if (Schema::hasColumn('cinemas', 'city')) {
                $table->dropColumn('city');
            }
        });
    }
};
