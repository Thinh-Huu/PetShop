<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the old table
        Schema::dropIfExists('lichtiemphongtheoloai');
        Schema::dropIfExists('lichtiemphong');
        
        // Create new table
        Schema::create('lichtiemphong', function (Blueprint $table) {
            $table->integer('LichTiemID')->autoIncrement();
            $table->integer('ThuCungID');
            $table->integer('VacXinID');
            $table->date('NgayTiemDuKien');
            $table->date('NgayTiemThucTe')->nullable();
            $table->string('TrangThai', 50)->default('Chưa tiêm')->comment('Chưa tiêm, Đã tiêm, Đã hủy');
            $table->text('GhiChu')->nullable();
            
            // Add indexes for foreign keys
            $table->index('ThuCungID');
            $table->index('VacXinID');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop new table
        Schema::dropIfExists('lichtiemphong');
        
        // Recreate old table
        Schema::create('lichtiemphongtheoloai', function (Blueprint $table) {
            $table->integer('LichTiemID')->autoIncrement();
            $table->integer('GiongLoaiID');
            $table->integer('VacXinID');
            $table->string('ThoiDiemTiem', 100)->comment('VD: 6 tuần tuổi, hàng năm');
            $table->text('GhiChu')->nullable();
            
            $table->foreign('GiongLoaiID')->references('GiongLoaiID')->on('giongloaithucung');
            $table->foreign('VacXinID')->references('VacXinID')->on('vacxin');
        });
    }
};
