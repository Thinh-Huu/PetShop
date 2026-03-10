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
        Schema::create('benh_an', function (Blueprint $table) {
            $table->id('BenhAnID');
            $table->integer('ThuCungID');
            $table->integer('NhanVienID')->nullable();
            $table->date('NgayKham');
            $table->text('TrieuChung')->nullable();
            $table->text('ChanDoanSoBo')->nullable();
            $table->text('GhiChu')->nullable();
            $table->enum('TrangThai', ['Đang điều trị', 'Đã khỏi', 'Cần theo dõi', 'Tái khám'])->default('Đang điều trị');
            $table->timestamps();

            $table->foreign('ThuCungID')->references('ThuCungID')->on('ThuCung')->onDelete('cascade');
            $table->foreign('NhanVienID')->references('NhanVienID')->on('NhanVien')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('benh_an');
    }
};
