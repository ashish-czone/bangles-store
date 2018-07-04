<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 30/5/18
 * Time: 6:45 PM
 */

namespace Czone\Core\Tickets;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Settings\Settings;
use Czone\Core\Tickets\Models\Ticket;
use Czone\Core\Tickets\Policies\TicketPolicy;
use Czone\Theme\Menus\Menus;
use Illuminate\Support\ServiceProvider;

class TicketsServiceProvider extends ServiceProvider {

		public function boot()
		{
			$this->loadMigrationsFrom(__DIR__.'/migrations');
			$this->loadViewsFrom(__DIR__.'/views', 'tickets');

			\Gate::policy(Ticket::class, TicketPolicy::class);

			Permissions::register('Tickets', TicketConstants::getPermissions());

			Menus::addMenuSegment(10, 'tickets::tickets.menu');

		}
}