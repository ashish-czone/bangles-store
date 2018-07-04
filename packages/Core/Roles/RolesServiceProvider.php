<?php

namespace Czone\Core\Roles;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Roles\Models\Role;
use Czone\Core\Roles\Policies\RolePolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class RolesServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        $this->loadViewsFrom(__DIR__.'/views', 'roles');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->loadRoutesFrom(__DIR__.'/routes.php');

	    Permissions::register('roles', RolesConstants::getPermissions());

	    \Gate::policy(Role::class, RolePolicy::class);
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

    	Relation::morphMap(
    		['roles'    =>  get_class(app(Role::class))]
	    );

    }
}
