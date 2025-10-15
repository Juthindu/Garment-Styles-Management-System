<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStylesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('styles', function (Blueprint $table) {
            $table->id();
            $table->string('style_number')->unique();
            $table->string('name');
            $table->string('customer')->nullable();
            $table->date('target_date')->nullable();          
            $table->date('start_date')->nullable();           
            $table->integer('total_quantity')->default(0);     
            $table->integer('complete_quantity')->default(0);          
            $table->text('description')->nullable();  
            $table->string('status')->nullable();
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
        Schema::dropIfExists('styles');
    }
}
