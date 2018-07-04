<?php

namespace Czone\Core\Newsletters;

use Carbon\Carbon;
use Czone\Core\Api\Events\DayStartedEvent;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Newsletters\Jobs\SendNewsletters;
use Czone\Core\Newsletters\Models\NewsletterQueue;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Newsletters\Models\NewsletterTemplate;
use Czone\Core\Newsletters\Policies\NewsletterQueuePolicy;
use Czone\Core\Newsletters\Policies\NewsletterSubscriberPolicy;
use Czone\Core\Newsletters\Policies\NewsletterTemplatePolicy;
use Czone\Core\Newsletters\Subscribers\NotificationSubscriber;
use Czone\Theme\Menus\Menus;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\ServiceProvider;

class NewslettersServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
    	\Gate::policy(NewsletterQueue::class, NewsletterQueuePolicy::class);
	    \Gate::policy(NewsletterSubscriber::class, NewsletterSubscriberPolicy::class);
	    \Gate::policy(NewsletterTemplate::class, NewsletterTemplatePolicy::class);

	    \Event::subscribe(NotificationSubscriber::class);

        $this->loadRoutesFrom(__DIR__.'/routes.php');

        $this->loadMigrationsFrom(__DIR__.'/migrations');

        $this->loadViewsFrom(__DIR__.'/views', 'newsletters');


        \App::booted(function () {
            $schedule = app(Schedule::class);
            $schedule->job(new SendNewsletters())->daily();

        });
    }

    public function register()
    {
    	Menus::addMenuSegment(9, 'newsletters::newsletters.menu');

	    Permissions::register('newsletter_templates', NewslettersConstants::getPermissions());
    }
}