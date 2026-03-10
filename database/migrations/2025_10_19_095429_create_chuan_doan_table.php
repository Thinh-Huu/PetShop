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
        Schema::create('chuan_doan', function (Blueprint $table) {
            $table->id('ChuanDoanID');
            $table->unsignedBigInteger('BenhAnID');
            $table->string('TenBenh');
            $table->text('MoTa')->nullable();
            $table->enum('MucDoNghiemTrong', ['Nhẹ', 'Trung bình', 'Nặng', 'Nguy kịch'])->default('Trung bình');
            $table->date('NgayChuanDoan');
            $table->timestamps();

            $table->foreign('BenhAnID')->references('BenhAnID')->on('benh_an')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chuan_doan');
    }
};
