<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertWidgetsDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('widgets')->truncate();
        DB::table('widgets')->insert(array(
	        array('id' => '1','title' => 'Featured Products','widget' => 'catalog::featured_products','published' => '1','position' => '2','theme_position' => 'content','theme' => 'bs3','options' => '{"limit":"10"}','created_at' => '2018-03-13 19:18:32','updated_at' => '2018-03-13 19:31:08'),
	        array('id' => '2','title' => 'Latest Products','widget' => 'catalog::latest_products','published' => '1','position' => '3','theme_position' => 'content','theme' => 'bs3','options' => '{"limit":"10"}','created_at' => '2018-03-13 19:18:58','updated_at' => '2018-03-13 19:31:08'),
	        array('id' => '4','title' => NULL,'widget' => 'theme::banner_widget','published' => '1','position' => '1','theme_position' => 'content','theme' => 'bs3','options' => NULL,'created_at' => '2018-03-13 19:26:14','updated_at' => '2018-03-13 19:31:08')
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
	       DB::table('widgets')->truncate();
    }
}
