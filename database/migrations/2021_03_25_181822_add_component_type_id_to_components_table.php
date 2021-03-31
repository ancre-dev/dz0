<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddComponentTypeIdToComponentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('components', function (Blueprint $table) {

            $table->date('lastInspectionDate')->nullable()->after('status');
            $table->date('nextInspectionDate')->nullable()->after('lastInspectionDate');
            $table->foreignId('component_type_id')->constrained()->after('nextInspectionDate');
            $table->foreignId('rig_id')->nullable()->after('component_type_id');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('components', function (Blueprint $table) {
            $table->dropColumn('lastInspectionDate');
            $table->dropColumn('nextInspectionDate');
            $table->dropForeign(['component_type_id']);
            $table->dropForeign(['rig_id']);
            
        });
    }
}
