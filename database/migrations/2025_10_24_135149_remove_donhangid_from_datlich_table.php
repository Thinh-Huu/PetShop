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
        Schema::table('datlich', function (Blueprint $table) {
            $table->dropForeign('datlich_ibfk_1');
            $table->dropColumn('DonHangID');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datlich', function (Blueprint $table) {
            $table->integer('DonHangID')->nullable();
            $table->foreign('DonHangID')->references('DonHangID')->on('donhang')->onDelete('cascade');
        });
    }
};
