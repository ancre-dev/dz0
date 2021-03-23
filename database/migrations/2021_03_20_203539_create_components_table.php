<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComponentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('components', function (Blueprint $table) {
            $table->id();
            $table->String('type');
            $table->String('name')->nullable();
            $table->String('SN')->nullable();
            $table->date('madeDate')->nullable();
            $table->integer('jumpNumCheck')->default(0)->nullable();
            $table->integer('interval')->default(0);
            $table->String('intervalType');
            $table->String('description');
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('components');
    }
}
