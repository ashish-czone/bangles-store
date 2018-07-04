<?php

namespace Czone\Core\Watches;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Watches\Models\Watch;
use Czone\Core\Watches\Policies\WatchPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class WatchServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->loadViewsFrom(__DIR__.'/views', 'watches');

        Relation::morphMap([
            Watch::class
        ]);

	    \Gate::policy(Watch::class, WatchPolicy::class);

	    Permissions::register('watches', WatchesConstants::getPermissions());
    }

    public function register()
    {

    }
}