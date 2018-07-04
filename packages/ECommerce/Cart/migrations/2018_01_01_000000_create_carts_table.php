<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreateCartsTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('carts', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            $table->increments('id');
            $table->integer('customer_id')->nullable();
            $table->string('token', 1000)->nullable();
            $table->float('amount');
            $table->tinyInteger('is_active');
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
        Schema::drop('carts');
    }
}