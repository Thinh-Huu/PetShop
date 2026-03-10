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
        Schema::create('ket_qua_xet_nghiem', function (Blueprint $table) {
            $table->id('KetQuaXetNghiemID');
            $table->unsignedBigInteger('BenhAnID');
            $table->string('LoaiXetNghiem');
            $table->text('KetQua')->nullable();
            $table->date('NgayXetNghiem');
            $table->string('FileDinhKem')->nullable();
            $table->timestamps();

            $table->foreign('BenhAnID')->references('BenhAnID')->on('benh_an')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ket_qua_xet_nghiem');
    }
};
