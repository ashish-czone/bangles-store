<?php

namespace Czone\Core\Notifications;
use Czone\Core\Api\Module;
use Czone\Core\Api\ModuleRegistry;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Notifications\Listeners\GlobalEventListener;
use Czone\Core\Notifications\Models\Notification;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Czone\Core\Notifications\Policies\NotificationPolicy;
use Czone\Core\Notifications\Policies\NotificationTemplatePolicy;
use Czone\Core\Notifications\Policies\TemplatePolicy;
use Czone\Core\Notifications\Services\NotificationService;
use Czone\Theme\Menus\Menus;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class NotificationServiceProvider extends ServiceProvider {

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
    	Gate::policy(Notification::class, NotificationPolicy::class);
	    Gate::policy(NotificationTemplate::class, NotificationTemplatePolicy::class);

        $this->loadRoutesFrom(__DIR__.'/routes.php');
	    $this->loadMigrationsFrom(__DIR__.'/migrations');
	    $this->loadViewsFrom(__DIR__.'/views', 'notifications');

        //\Event::listen('eloquent.*', GlobalEventListener::class);

	    Menus::addMenuSegment(12, 'notifications::notification_templates.menu');

	    Permissions::register('notifications', NotificationsConstants::getPermissions());
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {


        $this->mergeConfigFrom(
            __DIR__.'/config/services.php', 'services'
        );

        $this->mergeConfigFrom(
            __DIR__.'/config/laravel-fcm-notification.php', 'laravel-fcm-notification'
        );

    }


}