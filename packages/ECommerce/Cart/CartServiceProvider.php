<?php

namespace Czone\ECommerce\Cart;

use Czone\ECommerce\Cart\Observers\LoginObserver;
use Illuminate\Auth\Events\Login;

class CartServiceProvider extends \Illuminate\Support\ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__ . '/views', 'cart');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        \Event::listen(Login::class, LoginObserver::class);
    }
}