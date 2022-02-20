<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWagesReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wages_reports', function (Blueprint $table) {
            $table->id();

            $table->date('startDate')->nullable();
            $table->date('endDate')->nullable();
            $table->integer('jumps')->default(0);
            $table->integer('packs')->default(0);
            $table->integer('flights')->default(0);
            $table->integer('wc1')->default(0);
            $table->float('wc2')->default(0);
            $table->float('amount_owed')->default(0);
            $table->float('amount_paid')->default(0);
            $table->float('over_under')->default(0);
            $table->string('detail')->nullable();
            $table->float('hrs')->default(0);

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
        Schema::dropIfExists('wages_reports');
    }
}
