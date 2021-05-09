<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackingJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packing_jobs', function (Blueprint $table) {
            $table->id();
            $table->integer('jobs')->default(0);
            $table->integer('cutaways')->default(0);    
            $table->integer('discrepancy')->default(0);
            $table->date('packDate')->nullable();
            $table->String('reason')->nullable();
            $table->foreignId('rig_id')->nullable()->constrained();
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
        Schema::dropIfExists('packing_jobs');
    }
}
