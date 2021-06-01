<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToPlainsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plains', function (Blueprint $table) {

            $table->tinyInteger('status')->default(1)->after('spots');
            $table->String('description')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('plains', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('description');
        });
    }
}
