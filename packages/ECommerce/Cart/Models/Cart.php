<?php

namespace Czone\ECommerce\Cart\Models;

use Illuminate\Database\Eloquent\Builder;

class Cart extends \Eloquent
{

    //id, user_id, created_at, updated_at, total

    public function cartItems(){
        return $this->hasMany(CartItem::class);
    }

    //Just a wrapper to get the conditions applied to get the user's current cart
    public function scopeCurrentCart(Builder $query){
	    /*if(\Auth::user()){
		    $query->where('user_id', \Auth::id())
		                 ->where('is_active', 1);
	    }else{
		    $token = \Cookie::get('cart_token');
		    $query->where('token', $token)
		                 ->where('is_active', 1);
	    }*/
        $token = \Cookie::get('cart_token');
        $query->where('token', $token)
            ->where('is_active', 1);
	    return $query;
    }

	public function updateTotalAmount(){
		$items = $this->cartItems()->with('cartable')->get();
		$amount = 0;
		foreach ($items as $item){
			$amount += $item->cartable->price*$item->quantity;
		}
		$this->amount = $amount;
		$this->save();
	}

    public function getFormattedAmountAttribute(){
        return config('catalog.currency_symbol').number_format($this->amount, 2);
    }
}