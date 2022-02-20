<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wages', function (Blueprint $table) {
            $table->id();


            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->float('break')->nullable();
            $table->float('notworking')->nullable();
            $table->date('workDate')->nullable();
            $table->float('amount_owed')->default(0);
            $table->float('hrs')->default(0);
            $table->string('other')->nullable();
            $table->foreignId('user_id')->nullable()->constrained();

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
        Schema::dropIfExists('wages');
    }
}
