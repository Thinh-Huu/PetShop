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
        Schema::create('lich_tai_kham', function (Blueprint $table) {
            $table->id('LichTaiKhamID');
            $table->unsignedBigInteger('BenhAnID');
            $table->dateTime('NgayHen');
            $table->text('LyDoTaiKham')->nullable();
            $table->enum('TrangThai', ['Chờ xác nhận', 'Đã xác nhận', 'Hoàn thành', 'Đã hủy'])->default('Chờ xác nhận');
            $table->text('GhiChu')->nullable();
            $table->timestamps();

            $table->foreign('BenhAnID')->references('BenhAnID')->on('benh_an')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lich_tai_kham');
    }
};
