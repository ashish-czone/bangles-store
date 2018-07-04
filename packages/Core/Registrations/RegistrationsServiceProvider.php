<?php

namespace Czone\Core\Registrations;


use Czone\Core\Registrations\Subscribers\RegistrationSubscriber;
use Illuminate\Support\ServiceProvider;

class RegistrationsServiceProvider extends ServiceProvider
{
	public function boot()
	{
		$this->loadMigrationsFrom(__DIR__.'/migrations');
		$this->loadRoutesFrom(__DIR__.'/routes.php');
		$this->loadViewsFrom(__DIR__.'/views', 'registrations');
	}

	public function register()
	{
		\Event::subscribe(RegistrationSubscriber::class);
	}
}