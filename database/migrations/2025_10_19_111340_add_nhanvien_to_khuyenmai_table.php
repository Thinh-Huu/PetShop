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
        Schema::table('KhuyenMai', function (Blueprint $table) {
            if (!Schema::hasColumn('KhuyenMai', 'NhanVienID')) {
                $table->integer('NhanVienID')->nullable()->after('KhuyenMaiID');
                $table->foreign('NhanVienID')->references('NhanVienID')->on('NhanVien')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('KhuyenMai', function (Blueprint $table) {
            $table->dropForeign(['NhanVienID']);
            $table->dropColumn('NhanVienID');
        });
    }
};
