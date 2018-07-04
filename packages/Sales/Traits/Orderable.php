<?php

namespace Czone\Sales\Traits;

use Czone\Sales\Models\Order;
use Czone\Sales\Models\OrderItem;

trait Orderable
{

    public function orderItem(){
        return $this->morphOne(OrderItem::class, 'orderable');
    }

    abstract public function onPaymentReceived(Order $order);
}