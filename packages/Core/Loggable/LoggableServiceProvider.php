<?php

namespace Czone\Core\Loggable;

use Illuminate\Support\ServiceProvider;

class LoggableServiceProvider extends ServiceProvider
{

    public function boot(){
        $this->loadMigrationsFrom(__DIR__.'/migrations');
    }
}