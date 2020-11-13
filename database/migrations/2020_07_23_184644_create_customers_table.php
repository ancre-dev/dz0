<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            // $table->string('firstName');
            // $table->string('lastName');
            $table->string('fullName');
            $table->string('emailAddress');
              $table->string('IDnumber')->nullable();
             $table->date('dateOfBirth')->nullable();
             $table->string('gender')->nullable();
             $table->float('weight')->nullable();
             $table->string('height')->nullable();

             $table->string('address1')->nullable();
             $table->string('city')->nullable();
             $table->string('state')->nullable();
             $table->string('postcode')->nullable();
            $table->string('countryCode');
            $table->string('phoneNumber')->nullable();
            $table->string('jump')->nullable();
            
            $table->uuid('client_id');
            $table->foreign('client_id')->references('id')->on('clients')->nullable();
            // $table->string('previousJumps')->nullable();
            // $table->string('uspaNum')->nullable();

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
        Schema::dropIfExists('customers');
    }
}
