<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 30/5/18
 * Time: 7:07 PM
 */

namespace Czone\Core\Tickets\Models;

class Ticket extends \Eloquent  {

	protected $fillable = ['ticketable_id', 'ticketable_type', 'reason', 'description'];

	public function ticketable()
	{
		return $this->morphTo();
	}
}