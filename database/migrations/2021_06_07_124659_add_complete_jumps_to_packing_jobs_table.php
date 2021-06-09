<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompleteJumpsToPackingJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('packing_jobs', function (Blueprint $table) {
            $table->integer('completeJumps')->default(0)->nullable()->after('jobs');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('packing_jobs', function (Blueprint $table) {
            $table->dropColumn('completeJumps');
        });
    }
}
