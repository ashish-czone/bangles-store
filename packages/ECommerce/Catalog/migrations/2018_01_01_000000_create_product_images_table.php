<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreateProductImagesTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_images', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            $table->increments('id');
            $table->string('file', 500);
            $table->string('file_metadata', 255);
            $table->string('file_thumbnails', 3000);
            $table->string('file_size');
            $table->smallInteger('position')->default(0);
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->integer('product_id');
	        $table->string('alt')->nullable();

            $table->index('product_id');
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
        Schema::drop('product_images');
    }
}