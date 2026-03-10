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
        Schema::table('datlich', function (Blueprint $table) {
            $table->timestamp('created_at')->nullable()->after('GhiChu');
            $table->timestamp('updated_at')->nullable()->after('created_at');
        });
        
        // Cập nhật created_at cho các bản ghi cũ (nếu có)
        // Sử dụng ThoiGianHen làm mốc thời gian tạm thời
        DB::statement("UPDATE datlich SET created_at = ThoiGianHen WHERE created_at IS NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datlich', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }
};
