<?php

namespace Czone\Credits;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class CreditServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->loadRoutesFrom(__DIR__.'/routes.php');

        $this->mergeConfigFrom(
            __DIR__.'/config/credit.php', 'credit'
        );


    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

    }



}