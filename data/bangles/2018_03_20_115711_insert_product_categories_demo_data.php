<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertProductCategoriesDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('product_categories')->insert(array(
	        array('id' => '1','title' => 'Bangles','slug' => 'bangles','parent_id' => '0','path' => '/1','level' => '0','description' => NULL,'created_at' => '2018-03-13 18:48:28','updated_at' => '2018-03-13 18:48:28','position' => '0'),
	        array('id' => '2','title' => 'Glass Bangles','slug' => 'glass-bangles','parent_id' => '1','path' => '1/2','level' => '1','description' => NULL,'created_at' => '2018-03-13 18:48:36','updated_at' => '2018-03-13 18:48:36','position' => '0'),
	        array('id' => '3','title' => 'Plastic Bangles','slug' => 'plastic-bangles','parent_id' => '1','path' => '1/3','level' => '1','description' => NULL,'created_at' => '2018-03-13 18:48:42','updated_at' => '2018-03-13 18:48:42','position' => '0'),
	        array('id' => '4','title' => 'Plain Bangles','slug' => 'plain-bangles','parent_id' => '1','path' => '1/4','level' => '1','description' => NULL,'created_at' => '2018-03-13 18:48:47','updated_at' => '2018-03-13 18:49:19','position' => '0'),
	        array('id' => '5','title' => 'Gold Bangles','slug' => 'gold-bangles','parent_id' => '1','path' => '1/5','level' => '1','description' => NULL,'created_at' => '2018-03-13 18:48:58','updated_at' => '2018-03-13 18:48:58','position' => '0'),
	        array('id' => '6','title' => 'Matel Bangles','slug' => 'matel-bangles','parent_id' => '1','path' => '1/6','level' => '1','description' => NULL,'created_at' => '2018-03-13 18:49:10','updated_at' => '2018-03-13 18:49:10','position' => '0')
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('product_categories')->truncate();
    }
}
