<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertProductCategoriesRefDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('products_categories_ref')->insert(array(
	        array('id' => '4','product_id' => '1','product_category_id' => '2','created_at' => '2018-03-13 19:04:05','updated_at' => '2018-03-13 19:04:05'),
	        array('id' => '5','product_id' => '2','product_category_id' => '2','created_at' => '2018-03-13 19:06:27','updated_at' => '2018-03-13 19:06:27'),
	        array('id' => '7','product_id' => '3','product_category_id' => '5','created_at' => '2018-03-13 19:10:17','updated_at' => '2018-03-13 19:10:17'),
	        array('id' => '9','product_id' => '4','product_category_id' => '4','created_at' => '2018-03-13 19:12:16','updated_at' => '2018-03-13 19:12:16'),
	        array('id' => '11','product_id' => '5','product_category_id' => '3','created_at' => '2018-03-13 19:18:00','updated_at' => '2018-03-13 19:18:00'),
	        array('id' => '12','product_id' => '6','product_category_id' => '6','created_at' => '2018-03-14 12:16:09','updated_at' => '2018-03-14 12:16:09')
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('products_categories_ref')->truncate();
    }
}
