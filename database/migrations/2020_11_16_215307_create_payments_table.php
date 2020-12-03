<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // public function up()
    // {
    //     Schema::create('payments', function (Blueprint $table) {
    //         $table->id();
    //         $table->integer('jumps');
    //         $table->integer('packs');
    //         $table->integer('wc1');
    //         $table->integer('wc2');
    //         $table->float('amount_owed');
    //         $table->time('start_time');
    //         $table->time('end_time');
    //         $table->float('break');
    //         $table->float('notworking');
    //         $table->string('detail');
    //         $table->foreignId('user_id')->nullable()->constrained();

    //         $table->uuid('client_id');
    //         $table->foreign('client_id')->references('id')->on('clients');
    //         $table->timestamps();
    //     });
    // }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
