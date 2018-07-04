Dear {{$user->name}}, <br/>

We have received your payment of {{config('catalog.currency_symbol')}} {{$invoice->order->total_amount}} at {{$invoice->created_at}}. Please find the invoice attached with all the details.
