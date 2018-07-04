<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 14/02/18
 * Time: 6:54 PM
 */

namespace Czone\Sales\Traits;


use Czone\Sales\Models\Order;

trait HasOrders
{

    public static function bootHasOrders(){
        static::deleted(function (\Eloquent $eloquent){
            $eloquent->orders->each->delete();
        });
    }

    public function orders(){
        return $this->hasMany(Order::class);
    }
}