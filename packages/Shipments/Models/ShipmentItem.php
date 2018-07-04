<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 17/2/18
 * Time: 12:46 PM
 */

namespace Czone\Shipments\Models;


class ShipmentItem extends \Eloquent {

	protected $fillable = ['shipment_id', 'item_id', 'item_type', 'quantity'];

	public function item()
	{
		return $this->morphTo('item');
	}
}