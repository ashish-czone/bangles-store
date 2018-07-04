<?php

namespace Czone\ECommerce\Cart\Observers;

use Czone\ECommerce\Cart\Models\Cart;
use Illuminate\Auth\Events\Login;

class LoginObserver
{

    public function handle(Login $event)
    {
        $token = \Cookie::get('cart_token');
        if($token){
            Cart::where('token', $token)
                ->whereNull('customer_id')
                ->update(['customer_id' => $event->user->id]);
        }

    }

}