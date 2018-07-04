<?php

namespace Czone\Shipments;

use Czone\Core\Api\Module;
use Czone\Core\Api\ModuleRegistry;
use Czone\Core\Api\Utils;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\Shipments\Events\shipmentDeliveredEvent;
use Czone\Shipments\Models\Shipment;
use Czone\Shipments\Policies\ShipmentPolicy;
use Czone\Shipments\Subscribers\NotificationSubscriber;
use Illuminate\Support\ServiceProvider;

class ShipmentsServiceProvider extends ServiceProvider {

	public function boot()
	{
		\Gate::policy(Shipment::class, ShipmentPolicy::class);
		$this->loadMigrationsFrom(__DIR__.'/migrations');
		$this->loadRoutesFrom(__DIR__.'/routes.php');
		$this->loadViewsFrom(__DIR__.'/views', 'shipments');
		\Event::subscribe(NotificationSubscriber::class);

		Permissions::register('shipments', ShipmentsConstants::getPermissions());
	}

	public function register()
	{

	}
}