<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserIdColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('instructors', function (Blueprint $table) {

            
                $table->foreignID('user_id')->nullable()->constrained()->after('status');
        });

        Schema::table('pilots', function (Blueprint $table) {

            
                $table->foreignID('user_id')->nullable()->constrained()->after('status');
        });

        Schema::table('packers', function (Blueprint $table) {

            
                 $table->foreignID('user_id')->nullable()->constrained()->after('status');
        });
    
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('instructors', function (Blueprint $table) {
        $table->dropForeign('user_id');
       });

        Schema::table('pilots', function (Blueprint $table) {
        $table->dropForeign('user_id');
       });


        Schema::table('packers', function (Blueprint $table) {
        $table->dropForeign('user_id');
       });

    }
}
