Dear {{$user->name}}, <br/>

Order # {{$orderCanceled->order->id}} of Amount {{$orderCanceled->order->total_amount}} {{config('catalog.currency_symbol')}} has been canceled recently.