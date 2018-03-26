<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertAttributesDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('attributes')->insert(array(
	        array('id' => '1','created_at' => '2018-03-13 18:50:14','updated_at' => '2018-03-13 18:50:14','title' => 'Color'),
	        array('id' => '2','created_at' => '2018-03-13 18:50:41','updated_at' => '2018-03-13 18:50:41','title' => 'Size')
        ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('attributes')->truncate();
    }
}
