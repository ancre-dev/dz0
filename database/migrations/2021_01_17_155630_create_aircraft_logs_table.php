<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAircraftLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('aircraft_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plain_id')->nullable()->constrained();
            $table->float('hobbs')->default(0);
            $table->float('tachtime')->default(0);
            $table->integer('oil')->default(0);
            $table->integer('fuel')->default(0);
            $table->String('squawks')->nullable();
            $table->date('loadDate')->nullable();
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
        Schema::dropIfExists('aircraft_logs');
    }
}
