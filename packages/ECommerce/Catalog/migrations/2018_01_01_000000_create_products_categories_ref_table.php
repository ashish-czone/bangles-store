<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreateProductsCategoriesRefTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products_categories_ref', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            $table->increments('id');
            $table->integer('product_id');
            $table->integer('product_category_id');
            $table->dateTime('created_at');
            $table->dateTime('updated_at');

            $table->index('product_id');
            $table->index('product_category_id');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('products_categories_ref');
    }
}