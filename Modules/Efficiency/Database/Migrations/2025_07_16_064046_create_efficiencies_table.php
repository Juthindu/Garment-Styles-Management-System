<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEfficienciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('efficiencies', function (Blueprint $table) {
        $table->id();
        $table->date('date');
        $table->unsignedBigInteger('employee_id');
        $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        $table->unsignedBigInteger('line_id');
        $table->foreign('line_id')->references('id')->on('lines')->onDelete('cascade');
        $table->unsignedBigInteger('style_id');
        $table->foreign('style_id')->references('id')->on('styles')->onDelete('cascade');
        $table->float('day_efficiency');
        $table->unsignedInteger('amount');
        $table->string('etf_no');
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
        Schema::dropIfExists('efficiencies');
    }
}
