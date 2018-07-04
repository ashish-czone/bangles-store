<?php

namespace Czone\Attributes;

use Czone\Attributes\Models\Attribute;
use Czone\Attributes\Policies\AttributePolicy;
use Czone\Core\Authorization\Classes\Permissions;
use Illuminate\Support\ServiceProvider;

class AttributesServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__ . '/views', 'attributes');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        //$this->mergeConfigFrom(__DIR__.'/config/catalog.php', 'catalog');

	    \Gate::policy(Attribute::class, AttributePolicy::class);
	    Permissions::register('attributes', AttributesConstants::getPermissions());
    }

    public function register()
    {
	    
    }
}