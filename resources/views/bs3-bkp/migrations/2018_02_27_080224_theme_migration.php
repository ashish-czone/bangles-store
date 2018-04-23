<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ThemeMigration extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        $widgets = array(
            array(
                'title' => 'Featured Products',
                'widget' => 'catalog::featured_products',
                'published' => '1',
                'theme_position' => 'content',
                'theme' => 'bs3',
                'options' => [
                    "limit" => 9
                ]
            ),
            array(
                'title' => '',
                'widget' => 'theme::banner_widget',
                'published' => '1',
                'theme_position' => 'content',
                'theme' => 'bs3',
                'options' => [
                    "limit" => 10
                ]
            ),
            array(
                'title' => 'Latest Products',
                'widget' => 'catalog::latest_products',
                'published' => '1',
                'theme_position' => 'content',
                'theme' => 'bs3',
                'options' => [
                    "limit" => 10
                ]
            )
        );

        foreach ($widgets as $row){
            $widget = app(\Czone\Theme\Widgets\Models\Widget::class);
            $widget->forceFill($row)->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
