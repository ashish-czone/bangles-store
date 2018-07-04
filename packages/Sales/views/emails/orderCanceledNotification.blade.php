Dear {{$user->name}}, <br/>

Order # {{$orderCanceled->order->id}} Canceled. Amount {{$orderCanceled->order->total_amount}} {{config('catalog.currency_symbol')}} will be refunded soon.