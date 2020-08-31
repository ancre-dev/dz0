<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFlightsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();
            $table->integer('number');
            $table->tinyInteger('status')->default(1);
            $table->time('booked_time')->nullable();
            $table->time('departed_time')->nullable();
            $table->time('land_time')->nullable();
            $table->float('total_weight')->default(0);
            $table->integer('canopies')->default(0);
            $table->String('notes')->nullable();
            $table->longText('assigned_jumps')->nullable();
            $table->foreignId('plain_id')->nullable()->constrained();
            $table->foreignId('pilot_id')->nullable()->constrained();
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
        Schema::dropIfExists('flights');
    }
}
