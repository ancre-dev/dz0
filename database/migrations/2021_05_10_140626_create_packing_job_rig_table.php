<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackingJobRigTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packs', function (Blueprint $table) {
            $table->id();
            $table->integer('packing_job_id')->unsigned();
            $table->integer('rig_id')->unsigned();
            $table->integer('jobs')->default(0);
            $table->integer('cutaways')->default(0)->nullable();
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
        Schema::dropIfExists('packing_job_rig');
        Schema::dropIfExists('rig_id');
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('cutaways');
    }
}
