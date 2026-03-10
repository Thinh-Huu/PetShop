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
        Schema::create('chi_phi', function (Blueprint $table) {
            $table->id('ChiPhiID');
            $table->integer('NhanVienID')->nullable();
            $table->string('LoaiChiPhi'); // Lương, Nhập hàng, Điện nước, Bảo trì, Quảng cáo, Khác
            $table->string('TenChiPhi');
            $table->decimal('SoTien', 15, 2);
            $table->date('NgayChiPhi');
            $table->text('MoTa')->nullable();
            $table->string('NguoiThucHien')->nullable();
            $table->string('FileDinhKem')->nullable();
            $table->timestamps();

            $table->foreign('NhanVienID')->references('NhanVienID')->on('NhanVien')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_phi');
    }
};
