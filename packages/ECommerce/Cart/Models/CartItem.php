<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 15/01/18
 * Time: 4:28 PM
 */

namespace Czone\ECommerce\Cart\Models;


use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductVariant;

class CartItem extends \Eloquent
{

	protected $casts = [
		'quantity'  =>  'float'
	];


	public static function boot(){
		parent::boot();
		static::saved(function ($cartItem){
			$cartItem->cart->updateTotalAmount();
		});

		static::deleted(function ($cartItem){
			$cartItem->cart->updateTotalAmount();
		});
	}
    //id, cart_id, product_id

    public function cart(){
        return $this->belongsTo(Cart::class);
    }

    public function cartable(){
        return $this->morphTo();
    }

}