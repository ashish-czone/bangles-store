Dear {{$user->name}}, <br/>

Order # {{$orderRefunded->order->id}} that has been Canceled earlier. Amount {{$orderRefunded->order->total_amount}} {{config('catalog.currency_symbol')}} refunded.