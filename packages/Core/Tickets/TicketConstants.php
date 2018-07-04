<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 4/6/18
 * Time: 4:47 PM
 */

namespace Czone\Core\Tickets;


class TicketConstants {

	const PERM_TICKETS_VIEW = 'tickets.view';
	const PERM_TICKETS_UPDATE = 'tickets.update';
	const PERM_TICKETS_CREATE = 'tickets.create';
	const PERM_TICKETS_DELETE = 'tickets.delete';

	public static function getPermissions()
	{
		return [
			self::PERM_TICKETS_CREATE => 'Create new tickets',
			self::PERM_TICKETS_UPDATE => 'Edit ticket',
			self::PERM_TICKETS_DELETE => 'Delete ticket',
			self::PERM_TICKETS_VIEW   => 'View tickets'
		];
	}

}