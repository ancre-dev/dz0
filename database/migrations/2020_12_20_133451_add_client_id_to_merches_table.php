<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddClientIdToMerchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('merches', function (Blueprint $table) {

            $table->uuid('client_id')->after('category');
             $table->foreign('client_id')->references('id')->on('clients')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('merches', function (Blueprint $table) {
            $table->dropForeign('client_id_foreign');
            //
        });
    }
}
