<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableOrderItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->morphs('orderable');
	        $table->integer('order_id');
	        $table->string('title', 190);
	        $table->string('sku', 190)->nullable();
            $table->float('price');
            $table->float('quantity');
	        //$table->float('tax_percent')->nullable();
            $table->float('tax_amount')->nullable();
	        $table->index('order_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_items');
    }
}
