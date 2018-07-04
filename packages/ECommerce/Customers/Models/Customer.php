<?php

namespace Czone\ECommerce\Customers\Models;

use Czone\Core\Addresses\Models\Address;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Czone\Core\Users\Models\AbstractUser;
use Czone\Sales\Models\Order;
use Czone\Sales\Models\OrderAddress;

class Customer extends AbstractUser
{
    protected $attributes = [
        'status' => self::STATUS_PENDING,
    ];

    public function orders()
    {
    	return $this->hasMany(Order::class);
    }

    public function default_billing_address()
    {
    	return $this->morphOne(Address::class, 'userable')
		        ->where('address_type', '=', OrderAddress::ADDRESS_TYPE_BILLING)
		        ->where('default', '=', 1)
		    ;
    }

    public function default_shipping_address()
    {
	    return $this->morphOne(Address::class, 'userable')
		        ->where('address_type', '=', OrderAddress::ADDRESS_TYPE_SHIPPING)
	            ->where('default', '=', 1);
    }

    public function addresses()
    {
    	return $this->morphMany(Address::class, 'userable');
    }

}