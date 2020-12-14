<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentMethodToBillsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->String('paymentMethod')->nullable()->after('merch_id');
            $table->integer('price')->nullable()->after('paymentMethod');
            $table->String('paymentStatus')->nullable()->after('price');
            $table->String('notes')->nullable()->after('paymentStatus');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bills', function (Blueprint $table) {

            $table->dropColumn('paymentMethod');
            $table->dropColumn('price');
            $table->dropColumn('paymentStatus');
            $table->dropColumn('notes');
        });
    }
}
