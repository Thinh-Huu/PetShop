<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('datlich', function (Blueprint $table) {
            if (!Schema::hasColumn('datlich', 'DV_SPID')) {
                $table->integer('DV_SPID')->nullable()->after('ThuCungID');
                $table->foreign('DV_SPID')
                      ->references('DV_SPID')
                      ->on('dichvu_sanpham')
                      ->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('datlich', function (Blueprint $table) {
            if (Schema::hasColumn('datlich', 'DV_SPID')) {
                $sm = Schema::getConnection()->getDoctrineSchemaManager();
                $doctrineTable = $sm->listTableDetails($table->getTable());
                if ($doctrineTable->hasForeignKey('datlich_dv_spid_foreign')) {
                    $table->dropForeign('datlich_dv_spid_foreign');
                }
                $table->dropColumn('DV_SPID');
            }
        });
    }
};
