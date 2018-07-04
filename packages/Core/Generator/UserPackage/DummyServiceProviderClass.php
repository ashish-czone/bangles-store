<?php

namespace DummyNamespace;

use Czone\Core\Api\Auth\CustomEloquentUserProvider;
use Czone\Core\Authorization\Classes\Permissions;
use DummyNamespace\Policies\DummyPolicyClass;
use DummyNamespace\Subscribers\DummyNotificationSubscriberClass;
use DummyNamespace\Subscribers\DummySubscriberClass;
use DummyNamespace\Models\DummyClassName;
use Czone\Core\Registrations\Models\Registration;
use Czone\Theme\Menus\Menus;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class DummyServiceProviderClass extends ServiceProvider
{

    public function boot()
    {

	    \Gate::policy(DummyClassName::class, DummyPolicyClass::class);

        //Set default guard as 'DummyVariableName'. We may override this guard via a middleware, as done in 'AdminAuthenticate' middleware

        //Add admin auth config
        config(['auth.guards.DummyVariableName' => [
            'driver' => 'session',
            'provider' => 'DummyTableName'
        ]]);

        config(['auth.providers.DummyTableName' => [
            'driver' => 'eloquent.DummyVariableName',
            'model' => DummyClassName::class,
        ]]);



        // Binding eloquent.admin to our EloquentAdminUserProvider
        \Auth::provider('eloquent.DummyVariableName', function($app, array $config) {
            return new CustomEloquentUserProvider($app['hash'], $config['model']);
        });

        Relation::morphMap([
            DummyClassName::class
        ]);

	    \Event::subscribe(DummySubscriberClass::class);
	    \Event::subscribe(DummyNotificationSubscriberClass::class);

        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'DummyTableName');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
	    Menus::addMenuSegment(3, 'DummyTableName::DummyTableName.menu');
	    Permissions::register('DummyTableName', DummyConstantsClass::getPermissions());
    }

    public function register()
    {

    }
}