<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrepaidToAgentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agents', function (Blueprint $table) {

            $table->boolean('prepaid')->default(0)->after('email');
            $table->Integer('commission')->default(0)->after('prepaid');
            $table->Integer('phone')->nullable()->after('commission');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('agents', function (Blueprint $table) {
            $table->dropColumn('prepaid');
            $table->dropColumn('commission');
            $table->dropColumn('phone');
        });
    }
}
