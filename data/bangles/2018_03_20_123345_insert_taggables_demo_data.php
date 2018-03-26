<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertTaggablesDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('taggables')->insert(array(
	        array('id' => '1','taggable_id' => '1','taggable_type' => 'products','tag_id' => '1'),
	        array('id' => '2','taggable_id' => '2','taggable_type' => 'products','tag_id' => '1'),
	        array('id' => '3','taggable_id' => '3','taggable_type' => 'products','tag_id' => '1'),
	        array('id' => '4','taggable_id' => '4','taggable_type' => 'products','tag_id' => '1'),
	        array('id' => '5','taggable_id' => '5','taggable_type' => 'products','tag_id' => '1'),
	        array('id' => '6','taggable_id' => '6','taggable_type' => 'products','tag_id' => '1')
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('taggables')->truncate();
    }
}
