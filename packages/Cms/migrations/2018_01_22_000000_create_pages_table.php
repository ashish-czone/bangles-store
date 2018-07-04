<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreatePagesTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pages', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            $table->increments('id');
            $table->text('title', 255);
            $table->text('slug', 255);
            $table->mediumText('description')->nullable();
	        $table->string('status');
	        $table->string('metafields_title', 255)->nullable();
	        $table->longText('metafields_description')->nullable();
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
        Schema::drop('pages');
    }
}