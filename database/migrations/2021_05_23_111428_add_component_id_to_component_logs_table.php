<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddComponentIdToComponentLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('component_logs', function (Blueprint $table) {

            $table->dropForeign('component_logs_component_id_foreign');
            // $table->dropColumn('component_id');
            // $table->foreignId('component_id')->constrained();
                $table->foreign('component_id')
                ->references('id')->on('components')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('component_logs', function (Blueprint $table) {
            $table->foreignId('component_id')->constrained();
        });
    }
}
