<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->float('ccSales')->default(0);
            $table->float('ccTerminal')->default(0);
            $table->float('ccDiscrepancy')->default(0);
            $table->String('ccNotes')->nullable();

            $table->integer('ones')->default(0);
            $table->integer('fives')->default(0);
            $table->integer('tens')->default(0);
            $table->integer('twenties')->default(0);
            $table->integer('fifties')->default(0);
            $table->integer('hundreds')->default(0);

            $table->float('cashTomoStart')->default(0);
            $table->float('cashSales')->default(0);
            $table->float('cashDiscrepancy')->default(0);
            $table->String('cashNotes')->nullable();
            $table->float('deposited')->default(0);
            $table->String('report')->nullable();
            $table->uuid('client_id');
            $table->foreign('client_id')->references('id')->on('clients')->nullable();
            $table->date('saleDate')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales');
    }
}
