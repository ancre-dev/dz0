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
            //  $table->string('fullname');
            //  $table->string('IDnumber')->nullable();
            // $table->date('dateOfBirth')->nullable();
            // $table->date('gender')->nullable();
            // $table->string('weight')->nullable();
            // $table->string('height')->nullable();

            // $table->string('streetAddress')->nullable();
            // $table->string('city')->nullable();
            // $table->string('state')->nullable();
            // $table->string('zicode')->nullable();
            // $table->string('country')->nullable();
            // $table->string('phoneNumber')->nullable();
            $table->string('emailAddress');
            // $table->string('previousJumps');
            // $table->string('uspaNum');
            
            
            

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
