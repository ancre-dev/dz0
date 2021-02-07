<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductIdToMerchesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('merches', function (Blueprint $table) {
            $table->String('productId')->nullable()->after('category');
            $table->String('code')->nullable()->after('productId');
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
            $table->dropColumn('productId');
            $table->dropColumn('code');
            
        });
    }
}
