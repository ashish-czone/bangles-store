<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 17/2/18
 * Time: 12:46 PM
 */

namespace Czone\Shipments\Models;


use Czone\Sales\Models\Order;

class Shipment extends \Eloquent {

	protected $fillable = ['order_id', 'carrier', 'status', 'tracking_number', 'send_notification'];

	protected $attributes = [
		'send_notification' =>  0,
		'status'    =>  self::STATUS_SHIPMENT_PLACED
	];

	const STATUS_SHIPMENT_PLACED            =   'placed';
	const STATUS_SHIPMENT_CANCELED          =   'canceled';
	const STATUS_SHIPMENT_OUT_FOR_DELIVERY  =   'out_for_delivery';
	const STATUS_SHIPMENT_DELIVERED         =   'delivered';

	public static function shipmentStatusOptions()
	{
		return [
			self::STATUS_SHIPMENT_PLACED        =>  'Placed',
			self::STATUS_SHIPMENT_CANCELED      =>  'Canceled',
			self::STATUS_SHIPMENT_DELIVERED     =>  'Delivered'
		];
	}

	public function order()
	{
		return $this->belongsTo(Order::class);
	}

	public function shipmentItems()
	{
		return $this->hasMany(ShipmentItem::class);
	}
}