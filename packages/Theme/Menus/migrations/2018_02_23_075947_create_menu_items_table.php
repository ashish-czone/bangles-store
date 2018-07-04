<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMenuItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->increments('id');
	        $table->integer('menu_id');
	        $table->string('title', 3000);
	        $table->string('route', 3000);
	        $table->string('type', 255)->nullable();
	        $table->text('params')->nullable();
	        $table->string('alt_label')->nullable();
	        $table->integer('parent_id')->default(0);
	        $table->string('path', 255)->nullable();
	        $table->smallInteger('level')->default(0);
	        $table->smallInteger('position')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('menu_items');
    }
}
