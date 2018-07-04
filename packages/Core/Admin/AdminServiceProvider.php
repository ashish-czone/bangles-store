<?php

namespace Czone\Core\Admin;

use Czone\Core\Admin\Auth\EloquentAdminUserProvider;
use Czone\Core\Admin\Middleware\AdminAuthenticate;
use Czone\Core\Admin\Middleware\AreaMiddleware;
use Czone\Core\Api\Auth\CustomEloquentUserProvider;
use Czone\Core\Users\Models\User;
use Illuminate\Support\ServiceProvider;

class AdminServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot(\Illuminate\Http\Request $request)
    {
        /*$this->app->router->group(['namespace' => 'Czone\Admin\Controllers'],
            function(){
                require __DIR__.'/routes.php';
            });*/
        config(['themes.admin_theme' => 'bs3-admin']);


        //Change admin cookie name
        config(['session.cookie' => 'admin_'.config('session.cookie')]);
        //config(['session.path' => '/admin/']);

        //Add admin auth config
        config(['auth.guards.admin' => [
            'driver' => 'session',
            'provider' => 'admins'
        ]]);

        config(['auth.providers.admins' => [
            'driver' => 'eloquent.admin',
            'model' => get_class(app(User::class)),
        ]]);



        // Binding eloquent.admin to our EloquentAdminUserProvider
        \Auth::provider('eloquent.admin', function($app, array $config) {
	        return new CustomEloquentUserProvider($app['hash'], $config['model']);
        });

	    $this->app->booted(function (){
		    $this->loadRoutesFrom(__DIR__.'/routes.php');
	    });



        $this->loadViewsFrom(__DIR__.'/views', 'admin');
        $this->loadMigrationsFrom(__DIR__.'/migrations');

        $this->app['router']->aliasMiddleware('auth.admin', AdminAuthenticate::class);
        $this->app['router']->aliasMiddleware('area', AreaMiddleware::class);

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
