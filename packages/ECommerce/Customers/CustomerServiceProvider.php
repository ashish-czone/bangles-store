<?php

namespace Czone\ECommerce\Customers;

use Czone\Core\Api\Auth\CustomEloquentUserProvider;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\ECommerce\Customers\Policies\CustomerPolicy;
use Czone\ECommerce\Customers\Subscribers\CustomerNotificationSubscriber;
use Czone\ECommerce\Customers\Subscribers\CustomerSubscriber;
use Czone\ECommerce\Customers\Models\Customer;
use Czone\Core\Registrations\Models\Registration;
use Czone\Theme\Menus\Menus;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class CustomerServiceProvider extends ServiceProvider
{

    public function boot()
    {

	    \Gate::policy(Customer::class, CustomerPolicy::class);

        //Set default guard as 'customer'. We may override this guard via a middleware, as done in 'AdminAuthenticate' middleware

        //Add admin auth config
        config(['auth.guards.customer' => [
            'driver' => 'session',
            'provider' => 'customers'
        ]]);

        config(['auth.providers.customers' => [
            'driver' => 'eloquent.customer',
            'model' => Customer::class,
        ]]);



        // Binding eloquent.admin to our EloquentAdminUserProvider
        \Auth::provider('eloquent.customer', function($app, array $config) {
            return new CustomEloquentUserProvider($app['hash'], $config['model']);
        });

        Relation::morphMap([
            Customer::class
        ]);

	    \Event::subscribe(CustomerSubscriber::class);
	    \Event::subscribe(CustomerNotificationSubscriber::class);

        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'customers');
        $this->loadMigrationsFrom(__DIR__.'/migrations');

	    Menus::addMenuSegment(3, 'customers::customers.menu');
	    Permissions::register('customers', CustomersConstants::getPermissions());
    }

    public function register()
    {

    }
}