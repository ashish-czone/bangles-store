<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertAttributeValuesRefDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
	public function up()
	{
		DB::table('attribute_values_ref')->insert(array(
			array('id' => '11','created_at' => '2018-03-13 19:03:24','updated_at' => '2018-03-13 19:03:24','attribute_value_id' => '1','attributable_id' => '2','attributable_type' => 'product_variants'),
			array('id' => '12','created_at' => '2018-03-13 19:03:24','updated_at' => '2018-03-13 19:03:24','attribute_value_id' => '6','attributable_id' => '2','attributable_type' => 'product_variants'),
			array('id' => '13','created_at' => '2018-03-13 19:03:48','updated_at' => '2018-03-13 19:03:48','attribute_value_id' => '1','attributable_id' => '3','attributable_type' => 'product_variants'),
			array('id' => '14','created_at' => '2018-03-13 19:03:48','updated_at' => '2018-03-13 19:03:48','attribute_value_id' => '7','attributable_id' => '3','attributable_type' => 'product_variants'),
			array('id' => '19','created_at' => '2018-03-13 19:07:07','updated_at' => '2018-03-13 19:07:07','attribute_value_id' => '2','attributable_id' => '4','attributable_type' => 'product_variants'),
			array('id' => '20','created_at' => '2018-03-13 19:07:07','updated_at' => '2018-03-13 19:07:07','attribute_value_id' => '5','attributable_id' => '4','attributable_type' => 'product_variants'),
			array('id' => '21','created_at' => '2018-03-13 19:07:31','updated_at' => '2018-03-13 19:07:31','attribute_value_id' => '3','attributable_id' => '5','attributable_type' => 'product_variants'),
			array('id' => '22','created_at' => '2018-03-13 19:07:31','updated_at' => '2018-03-13 19:07:31','attribute_value_id' => '5','attributable_id' => '5','attributable_type' => 'product_variants'),
			array('id' => '25','created_at' => '2018-03-13 19:09:48','updated_at' => '2018-03-13 19:09:48','attribute_value_id' => '4','attributable_id' => '6','attributable_type' => 'product_variants'),
			array('id' => '26','created_at' => '2018-03-13 19:09:48','updated_at' => '2018-03-13 19:09:48','attribute_value_id' => '5','attributable_id' => '6','attributable_type' => 'product_variants'),
			array('id' => '31','created_at' => '2018-03-13 19:12:42','updated_at' => '2018-03-13 19:12:42','attribute_value_id' => '3','attributable_id' => '7','attributable_type' => 'product_variants'),
			array('id' => '32','created_at' => '2018-03-13 19:12:42','updated_at' => '2018-03-13 19:12:42','attribute_value_id' => '5','attributable_id' => '7','attributable_type' => 'product_variants'),
			array('id' => '33','created_at' => '2018-03-13 19:12:57','updated_at' => '2018-03-13 19:12:57','attribute_value_id' => '3','attributable_id' => '8','attributable_type' => 'product_variants'),
			array('id' => '34','created_at' => '2018-03-13 19:12:57','updated_at' => '2018-03-13 19:12:57','attribute_value_id' => '6','attributable_id' => '8','attributable_type' => 'product_variants'),
			array('id' => '41','created_at' => '2018-03-13 19:17:16','updated_at' => '2018-03-13 19:17:16','attribute_value_id' => '2','attributable_id' => '9','attributable_type' => 'product_variants'),
			array('id' => '42','created_at' => '2018-03-13 19:17:16','updated_at' => '2018-03-13 19:17:16','attribute_value_id' => '7','attributable_id' => '9','attributable_type' => 'product_variants'),
			array('id' => '45','created_at' => '2018-03-13 19:17:36','updated_at' => '2018-03-13 19:17:36','attribute_value_id' => '3','attributable_id' => '10','attributable_type' => 'product_variants'),
			array('id' => '46','created_at' => '2018-03-13 19:17:36','updated_at' => '2018-03-13 19:17:36','attribute_value_id' => '7','attributable_id' => '10','attributable_type' => 'product_variants'),
			array('id' => '55','created_at' => '2018-03-14 12:37:26','updated_at' => '2018-03-14 12:37:26','attribute_value_id' => '1','attributable_id' => '12','attributable_type' => 'product_variants'),
			array('id' => '56','created_at' => '2018-03-14 12:37:26','updated_at' => '2018-03-14 12:37:26','attribute_value_id' => '6','attributable_id' => '12','attributable_type' => 'product_variants'),
			array('id' => '57','created_at' => '2018-03-14 12:37:46','updated_at' => '2018-03-14 12:37:46','attribute_value_id' => '1','attributable_id' => '11','attributable_type' => 'product_variants'),
			array('id' => '58','created_at' => '2018-03-14 12:37:46','updated_at' => '2018-03-14 12:37:46','attribute_value_id' => '5','attributable_id' => '11','attributable_type' => 'product_variants')
		));
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		DB::table('attribute_values_ref')->truncate();
	}
}
