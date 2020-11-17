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
            $table->tinyInteger('status')->default(1);
            $table->boolean('group')->default(0);
            $table->float('overweight')->nullable();
            $table->float('discount')->default(0);
            $table->integer('tips')->default(0);
            $table->integer('total')->default(0);
            $table->dateTime('startTime');
            $table->String('productId');
            $table->String('productName');
            $table->String('code');
            //$table->integer('participants');

            $table->string('price');
            $table->String('bookingNumber');

            
             $table->foreignId('flight_id')->nullable()->constrained();
             $table->foreignId('customer_id')->constrained();
             $table->foreignId('instructor_id')->nullable()->constrained();
             $table->foreignId('agent_id')->nullable()->constrained();
             $table->String('paymentMethod')->nullable();
             $table->String('transport')->nullable();
             $table->String('creationAgent')->nullable();
             $table->String('notes')->nullable();
             $table->tinyInteger('transportStatus')->default('1');
             $table->uuid('client_id');
             $table->foreign('client_id')->references('id')->on('clients');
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
