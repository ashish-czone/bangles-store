<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertProductVariantsDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('product_variants')->insert(array(
	        array('id' => '2','sku' => 'black-bangles-001-Black-medium','title' => 'Black-medium','created_at' => '2018-03-13 18:59:49','updated_at' => '2018-03-13 19:04:05','quantity' => '1.00','position' => '1','price' => '860.00','compare_at_price' => '900.00','product_id' => '1','requires_shipping' => '1','tax_class_id' => '2','weight' => '120.00','weight_unit' => 'kg','product_image_id' => '2','user_id' => '1'),
	        array('id' => '3','sku' => 'black-bangles-001-Black-large','title' => 'Black-large','created_at' => '2018-03-13 18:59:49','updated_at' => '2018-03-13 19:04:05','quantity' => '1.00','position' => '1','price' => '870.00','compare_at_price' => '900.00','product_id' => '1','requires_shipping' => '1','tax_class_id' => '2','weight' => '120.00','weight_unit' => 'kg','product_image_id' => '2','user_id' => '1'),
	        array('id' => '4','sku' => 'gls-0124-Pink-small','title' => 'Pink-small','created_at' => '2018-03-13 19:06:26','updated_at' => '2018-03-13 19:07:07','quantity' => '1.00','position' => '1','price' => '700.00','compare_at_price' => '1000.00','product_id' => '2','requires_shipping' => '1','tax_class_id' => '1','weight' => '77.00','weight_unit' => '0','product_image_id' => '4','user_id' => '1'),
	        array('id' => '5','sku' => 'gls-0124-Purpule-small','title' => 'Purpule-small','created_at' => '2018-03-13 19:06:26','updated_at' => '2018-03-13 19:07:31','quantity' => '1.00','position' => '1','price' => '710.00','compare_at_price' => '1000.00','product_id' => '2','requires_shipping' => '1','tax_class_id' => '3','weight' => '11.00','weight_unit' => '1','product_image_id' => '7','user_id' => '1'),
	        array('id' => '6','sku' => 'gld-895-Blue-small','title' => 'Default title','created_at' => '2018-03-13 19:09:14','updated_at' => '2018-03-13 19:10:17','quantity' => '1.00','position' => '1','price' => '2200.00','compare_at_price' => '2500.00','product_id' => '3','requires_shipping' => '1','tax_class_id' => NULL,'weight' => '78.00','weight_unit' => 'oz','product_image_id' => '9','user_id' => '1'),
	        array('id' => '7','sku' => NULL,'title' => 'Default title','created_at' => '2018-03-13 19:12:16','updated_at' => '2018-03-13 19:12:42','quantity' => '1.00','position' => '1','price' => '15.00','compare_at_price' => '25.00','product_id' => '4','requires_shipping' => '1','tax_class_id' => '2','weight' => '74.00','weight_unit' => '0','product_image_id' => '12','user_id' => '1'),
	        array('id' => '8','sku' => NULL,'title' => 'Default title','created_at' => '2018-03-13 19:12:16','updated_at' => '2018-03-13 19:12:57','quantity' => '1.00','position' => '1','price' => '20.00','compare_at_price' => '25.00','product_id' => '4','requires_shipping' => '1','tax_class_id' => '2','weight' => '78.00','weight_unit' => '0','product_image_id' => NULL,'user_id' => '1'),
	        array('id' => '9','sku' => NULL,'title' => 'plst bangles','created_at' => '2018-03-13 19:16:38','updated_at' => '2018-03-13 19:17:48','quantity' => '1.00','position' => '1','price' => '122.00','compare_at_price' => '150.00','product_id' => '5','requires_shipping' => '1','tax_class_id' => NULL,'weight' => '567.00','weight_unit' => 'kg','product_image_id' => '15','user_id' => '1'),
	        array('id' => '10','sku' => NULL,'title' => 'Default title','created_at' => '2018-03-13 19:16:38','updated_at' => '2018-03-13 19:17:48','quantity' => '1.00','position' => '1','price' => '145.00','compare_at_price' => '150.00','product_id' => '5','requires_shipping' => '1','tax_class_id' => NULL,'weight' => '567.00','weight_unit' => 'kg','product_image_id' => '16','user_id' => '1'),
	        array('id' => '11','sku' => 'mtl-012245-Black-small','title' => 'Black-small','created_at' => '2018-03-14 12:16:09','updated_at' => '2018-03-14 12:37:40','quantity' => '1.00','position' => '1','price' => '890.00','compare_at_price' => '900.00','product_id' => '6','requires_shipping' => '1','tax_class_id' => '2','weight' => '112.00','weight_unit' => '0','product_image_id' => '19','user_id' => '1'),
	        array('id' => '12','sku' => 'mtl-012245-Black-medium','title' => 'Black-medium','created_at' => '2018-03-14 12:16:09','updated_at' => '2018-03-14 12:37:26','quantity' => '1.00','position' => '1','price' => '890.00','compare_at_price' => '900.00','product_id' => '6','requires_shipping' => '1','tax_class_id' => NULL,'weight' => '120.00','weight_unit' => '0','product_image_id' => '18','user_id' => '1')
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('product_variants')->truncate();
    }
}
