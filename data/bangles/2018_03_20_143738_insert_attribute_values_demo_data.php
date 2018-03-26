<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertAttributeValuesDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
	public function up()
	{
		DB::table('attribute_values')->insert(array(
			array('id' => '1','created_at' => '2018-03-13 18:50:14','updated_at' => '2018-03-13 18:50:14','title' => 'Black','attribute_id' => '1'),
			array('id' => '2','created_at' => '2018-03-13 18:50:14','updated_at' => '2018-03-13 18:50:14','title' => 'Pink','attribute_id' => '1'),
			array('id' => '3','created_at' => '2018-03-13 18:50:14','updated_at' => '2018-03-13 18:50:14','title' => 'Purpule','attribute_id' => '1'),
			array('id' => '4','created_at' => '2018-03-13 18:50:14','updated_at' => '2018-03-13 18:50:14','title' => 'Blue','attribute_id' => '1'),
			array('id' => '5','created_at' => '2018-03-13 18:50:41','updated_at' => '2018-03-13 18:50:41','title' => 'small','attribute_id' => '2'),
			array('id' => '6','created_at' => '2018-03-13 18:50:41','updated_at' => '2018-03-13 18:50:41','title' => 'medium','attribute_id' => '2'),
			array('id' => '7','created_at' => '2018-03-13 18:50:41','updated_at' => '2018-03-13 18:50:41','title' => 'large','attribute_id' => '2')
		));
	}

	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		DB::table('attribute_values')->truncate();
	}
}
