<?php

namespace Czone\Subscriptions;
use Czone\Subscriptions\Models\Subscription;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class SubscriptionServiceProvider extends ServiceProvider {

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
            __DIR__.'/config/subscription.php', 'subscription'
        );

        \App::booted(function () {
            $schedule = app(Schedule::class);
            $schedule->call(function (){
                app(Subscription::class)->fireScheduledEvents();
            })->daily();

        });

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