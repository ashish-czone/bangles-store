<?php

namespace Czone\Core\Crud;

use Czone\Core\Admin\Auth\EloquentAdminUserProvider;
use Czone\Core\Users\Models\User;
use Illuminate\Support\ServiceProvider;

class CrudServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->loadViewsFrom(__DIR__.'/views', 'crud');


    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

    }
}
