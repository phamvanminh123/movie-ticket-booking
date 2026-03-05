<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('movies', function (Blueprint $table) {
            // Kiểm tra từng cột, chưa có mới thêm vào để chống lỗi Duplicate
            if (!Schema::hasColumn('movies', 'director')) {
                $table->string('director')->nullable();
            }
            if (!Schema::hasColumn('movies', 'cast')) {
                $table->string('cast')->nullable();
            }
            if (!Schema::hasColumn('movies', 'release_date')) {
                $table->date('release_date')->nullable();
            }
            if (!Schema::hasColumn('movies', 'trailer')) {
                $table->string('trailer')->nullable();
            }
            if (!Schema::hasColumn('movies', 'language')) {
                $table->string('language')->nullable();
            }
            if (!Schema::hasColumn('movies', 'status')) {
                $table->boolean('status')->default(1);
            }
            if (!Schema::hasColumn('movies', 'poster')) {
                $table->string('poster')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('movies', function (Blueprint $table) {
            $columns = ['director', 'cast', 'release_date', 'trailer', 'language', 'status'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('movies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};