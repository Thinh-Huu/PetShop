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
        Schema::create('ApDungKhuyenMai', function (Blueprint $table) {
            $table->id('ApDungKMID');
            $table->integer('KhuyenMaiID');
            $table->integer('DV_SPID');
            $table->timestamps();

            $table->foreign('KhuyenMaiID')->references('KhuyenMaiID')->on('KhuyenMai')->onDelete('cascade');
            $table->foreign('DV_SPID')->references('DV_SPID')->on('DichVu_SanPham')->onDelete('cascade');
            
            // Đảm bảo một sản phẩm chỉ được áp dụng một lần cho mỗi khuyến mãi
            $table->unique(['KhuyenMaiID', 'DV_SPID']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ApDungKhuyenMai');
    }
};
