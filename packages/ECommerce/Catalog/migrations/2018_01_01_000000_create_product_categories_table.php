<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreateProductCategoriesTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_categories', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            $table->increments('id');
            $table->string('title', 190);
            $table->string('slug', 190);
            $table->integer('parent_id')->default(0);
	        $table->string('status');
            $table->string('path')->nullable();
            $table->smallInteger('level')->default(0);
            $table->string('description', 255)->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->smallInteger('position')->default(0);

            $table->unique('title');
            $table->unique('slug');
            $table->index('path');
            $table->index('level');
            $table->index('parent_id');
            $table->index('position');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('product_categories');
    }
}