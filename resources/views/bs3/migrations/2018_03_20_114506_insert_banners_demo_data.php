<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertBannersDemoData extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('theme_banners')->truncate();
	    DB::table('theme_banners')
	      ->insert(array(
		      array('id' => '1','image' => 'http://localhost/czone_projects/e-store/bangles-store/public/storage/uploads/1572715209496135038851519739845facebook-banner.jpg','image_metadata' => '{"extension":"jpeg","filesize":91261}','image_thumbnails' => '{"SMALL_IMAGE":"http:\\/\\/localhost\\/czone_projects\\/e-store\\/bangles-store\\/public\\/storage\\/uploads\\/\\/1572715209496135038851519739845facebook-banner_150_150.jpg"}','image_size' => '91261','published' => '1','center_text' => 'Bangles Bangles','top_text' => 'Bangles Sale','link' => 'http://google.com','link_text' => 'sale','created_at' => '2018-03-13 19:30:13','updated_at' => '2018-03-13 19:30:13'),
		      array('id' => '2','image' => 'http://localhost/czone_projects/e-store/bangles-store/public/storage/uploads/44300215209496472638981519740032download.jpeg','image_metadata' => '{"extension":"jpeg","filesize":22035}','image_thumbnails' => '{"SMALL_IMAGE":"http:\\/\\/localhost\\/czone_projects\\/e-store\\/bangles-store\\/public\\/storage\\/uploads\\/\\/44300215209496472638981519740032download_150_150.jpeg"}','image_size' => '22035','published' => '1','center_text' => '50% Off','top_text' => 'Bangles Bangles','link' => 'http://google.com','link_text' => 'sale','created_at' => '2018-03-13 19:30:47','updated_at' => '2018-03-13 19:30:47')
	      ));
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('theme_banners')->truncate();
    }
}
