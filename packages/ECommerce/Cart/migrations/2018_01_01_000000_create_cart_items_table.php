<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreateCartItemsTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cart_items', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            $table->increments('id');
            $table->integer('cart_id');
            $table->nullableMorphs('cartable');
            $table->float('quantity');
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('cart_items');
    }
}