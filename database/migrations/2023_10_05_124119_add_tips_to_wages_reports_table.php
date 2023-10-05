<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTipsToWagesReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wages_reports', function (Blueprint $table) {
            $table->float('tips')->default(0)->nullable()->after('wc2');
            $table->float('staff_tips')->default(0)->nullable()->after('tips');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wages_reports', function (Blueprint $table) {
            $table->dropColumn('tips');
            $table->dropColumn('staff_tips');
        });
    }
}
