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
        Schema::create('don_thuoc', function (Blueprint $table) {
            $table->id('DonThuocID');
            $table->unsignedBigInteger('BenhAnID');
            $table->string('TenThuoc');
            $table->string('LieuLuong');
            $table->text('CachDung')->nullable();
            $table->integer('SoLuong')->default(1);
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
        Schema::dropIfExists('don_thuoc');
    }
};
