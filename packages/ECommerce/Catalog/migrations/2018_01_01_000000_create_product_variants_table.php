<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreateProductVariantsTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('product_variants');
        Schema::create('product_variants', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            //id, title, created_at, updated_at, quantity, position, price,compare_at_price, product_id, requires_shipping, sku, taxable, weight, weight_unit, product_image_id
            $table->increments('id');
            $table->string('sku', 190)->nullable();
            $table->string('title');
	        $table->string('type')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->float('quantity')->nullable();
            $table->smallInteger('position')->default(0);
            $table->float('price');
            $table->float('compare_at_price')->nullable();
            $table->integer('product_id');
            $table->boolean('requires_shipping');
            //$table->boolean('taxable');
	        $table->integer('tax_class_id')->nullable();
            $table->float('weight')->nullable();
            $table->string('weight_unit', 10)->nullable();
            $table->integer('product_image_id')->nullable();
            $table->integer('user_id');

            $table->index('title');
            $table->index('position');
            $table->index('price');
            $table->index('product_id');
            $table->index('product_image_id');
            //$table->unique('sku');

        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('product_variants');
    }
}