<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 19/12/17
 * Time: 4:56 PM
 */

namespace Czone\Banners;


use Illuminate\Support\ServiceProvider;

class BannersServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
    }

    public function register()
    {

    }
}