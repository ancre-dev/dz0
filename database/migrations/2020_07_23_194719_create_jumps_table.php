<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJumpsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jumps', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('status')->default('1');
            // $table->float('overweight')->nullable();
            // $table->float('discount')->nullable();
            $table->dateTime('startTime');
            //$table->dateTime('productId');
            //$table->dateTime('productName');

            //$table->string('price');
            //$table->integer('bookingNumber');
            // $table->foreignId('jumpType_id')->nullable()->constrained('jump_types');
             $table->foreignId('customer_id')->constrained();
            // $table->foreignId('instructor_id')->nullable()->constrained();
            // $table->foreignId('agent_id')->nullable()->constrained();
            // $table->String('paymentMethod');
            // $table->String('transport')->nullable();
            // $table->String('creationAgent')->nullable();
            // $table->tinyInteger('transportStatus')->default('1');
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
        Schema::dropIfExists('jumps');
    }
}
