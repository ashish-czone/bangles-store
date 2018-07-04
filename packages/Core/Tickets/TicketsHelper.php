<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 1/6/18
 * Time: 5:01 PM
 */

namespace Czone\Core\Tickets;

use Czone\Core\Tickets\Models\Ticket;


class TicketsHelper {

	const PERM_TICKET_VIEW = 'tickets.view';

	public static function create(array $data, $notifiersList = []): Ticket
	{
		$ticket = app(Ticket::class);

		$ticket->fill($data)->save();

		$ticket->load('ticketable');

		foreach ($notifiersList as $notify)
		{
			\Mail::send('tickets::emails.ticket_created_notification', ['ticket' => $ticket], function($message){

			});
		}

		return $ticket;
	}

}