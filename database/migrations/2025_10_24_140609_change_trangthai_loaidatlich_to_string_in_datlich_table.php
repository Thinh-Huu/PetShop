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
        Schema::table('datlich', function (Blueprint $table) {
            // Change TrangThaiLich from int to string
            $table->string('TrangThaiLich', 50)->default('Chờ xác nhận')->change();
            
            // Change LoaiDatLich from int to string
            $table->string('LoaiDatLich', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datlich', function (Blueprint $table) {
            // Revert back to int
            $table->integer('TrangThaiLich')->default(1)->comment('1: Đang chờ, 2: Đã xác nhận, 3: Hoàn thành')->change();
            $table->integer('LoaiDatLich')->comment('1: Cửa hàng, 2: Online')->change();
        });
    }
};
