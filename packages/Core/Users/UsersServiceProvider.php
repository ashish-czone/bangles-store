<?php

namespace Czone\Core\Users;


use Czone\Core\Api\Module;
use Czone\Core\Api\ModuleRegistry;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Settings\Settings;
use Czone\Core\Users\Models\User;
use Czone\Core\Users\Policies\UserPolicy;
use Czone\Core\Users\Subscribers\UserNotificationSubscriber;
use Czone\Core\Users\Subscribers\UserSubscriber;
use Czone\Theme\Menus\Menus;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;



class UsersServiceProvider extends ServiceProvider
{

    protected $policies = [
        User::class => UserPolicy::class,
    ];

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        foreach ($this->policies as $key => $value) {
            \Gate::policy($key, $value);
        }

        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'users');
	    $this->loadMigrationsFrom(__DIR__.'/migrations');

	    //Add admin auth config
	    config(['auth.providers.users.model' => User::class]);

	    Settings::addSegment('Users', [Settings::makeParams('Users', url('/admin/users/user_settings/config'), 'admin/users/user_settings/*', UsersConstants::PERM_USERS_CONFIGURE)]);

        \Event::subscribe(UserNotificationSubscriber::class);

        \Event::subscribe(UserSubscriber::class);

	    $userClass = get_class(app(User::class));

        Relation::morphMap([
            'users' => $userClass
        ]);

	    Permissions::register('users',  UsersConstants::getPermissions());
	    Menus::addMenuSegment(9, 'users::users.menu');
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {


	    //Menus::addMenuSegment(12, 'users::users.menu_myprofile');

	    //Menus::addMenuSegment(100, 'users::users.menu_logout');



        $this->mergeConfigRecursivelyFrom(
            __DIR__.'/config/users.php', 'users'
        );
        $module = new Module('users');
        ModuleRegistry::addModule('users', $module);

    }

    /**
     * Merge the given configuration with the existing configuration.
     *
     * @param  string  $path
     * @param  string  $key
     * @return void
     */
    protected function mergeConfigRecursivelyFrom($path, $key)
    {
        $config = $this->app['config']->get($key, []);

        $this->app['config']->set($key, array_merge_recursive(require $path, $config));
    }

}
