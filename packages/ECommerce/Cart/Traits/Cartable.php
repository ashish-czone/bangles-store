<?php

namespace Czone\ECommerce\Cart\Traits;

use Czone\ECommerce\Cart\Models\CartItem;

trait Cartable
{

    public function cartItems(){
        return $this->morphMany(CartItem::class, 'cartable');
    }

    public static function bootCartable(){
        static::deleted(function (\Eloquent $eloquent){
            $eloquent->cartItems->each->delete();
        });
    }
}