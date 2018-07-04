<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 29/09/17
 * Time: 2:19 PM
 */

namespace Czone\Sales\Models;


class OrderItem extends \Eloquent
{

    //order_id, orderable_id, orderable_type, title, price, quantity

	protected $primaryKey = 'id';
    protected $fillable =   ["order_id","orderable_id","orderable_type","quantity", 'title', 'sku', "price", "tax_amount"];

	protected $casts = [
		'quantity'  =>  'float'
	];

	protected $rules    =   [
			'order_id'  =>  'numeric',
			'price'     =>  'numeric',
			'quantity'  =>  'numeric',
			'tax_amount'=>  'numeric'
	];

	public static function boot(){
	    parent::boot();
	    static::saved(function ($orderItem){
            $orderItem->order->updateTotalAmount();
        });

        static::deleted(function ($orderItem){
            $orderItem->order->updateTotalAmount();
        });
    }

    public function order(){
        return $this->belongsTo(Order::class);
    }

    public function orderable(){
        return $this->morphTo();
    }
}