<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateThemeBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('theme_banners', function (Blueprint $table) {
            $table->increments('id');
	       /* $table->string('image', 255)->nullable();
	        $table->text('image_metadata')->nullable();
	        $table->text('image_thumbnails')->nullable();
	        $table->text('image_size')->nullable();*/
	        //$table->media('background_image');
	        //$table->media('image');
	        $table->string('status');
	        $table->string('center_text', 255);
	        $table->string('top_text', 255)->nullable();
	        $table->string('link', 1000)->nullable();
	        $table->string('link_text', 255)->nullable();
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
        Schema::dropIfExists('theme_banners');
    }
}
