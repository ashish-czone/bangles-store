<?php

/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/01/18
 * Time: 12:11 PM
 */
class CreateProductsTable extends \Illuminate\Database\Migrations\Migration
{

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function(\Illuminate\Database\Schema\Blueprint $table)
        {
            $table->increments('id');
            $table->string('title', 190);
            $table->string('slug', 190);
            $table->string('sku', 190)->nullable();
	        $table->string('status', 190);
	        $table->string('metafields_title', 255)->nullable();
	        $table->longText('metafields_description')->nullable();
	        $table->text('metafields_keywords')->nullable();
            $table->string('product_type', 100)->nullable();
            $table->string('vendor', 100)->nullable();
            $table->longText('description')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->dateTime('published_at')->nullable();
            $table->float('quantity')->nullable();
            $table->float('price');
            $table->float('compare_at_price')->nullable();
            $table->boolean('requires_shipping');
            //$table->boolean('taxable');
            $table->float('weight')->nullable();
            $table->string('weight_unit', 10)->nullable();
            $table->integer('user_id');
            $table->integer('tax_class_id')->nullable();

            $table->unique('title');
            //$table->unique('sku');
            $table->index('title');
	        $table->index('status');
            $table->index('price');
            $table->index('product_type');
            $table->index('vendor');
            $table->index('tax_class_id');


        });
        //Create fulltext index
        DB::statement('ALTER TABLE products ADD FULLTEXT fulltext_index('.implode(',', \Czone\ECommerce\Catalog\Models\Product::$fulltextColumns).')');
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('products');
    }
}