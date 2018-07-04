@php

        $urls   =   collect([
                        [
                                'url'   =>  url('/admin/sales/orders/index'),
                                'permission'    =>   Auth::user()->can('accessRule', [\Czone\Sales\Models\Order::class, \Czone\Sales\SalesConstants::PERM_ORDERS_VIEW])
                        ]
                    ]);

    $matches    =  [
                    'admin/sales/orders/*'
                   ];

    $matched    =   false;

foreach ($matches as $match)
{
    if(is_string($match) && \Request::is($match))
    {
        $matched   =   true;
        break;
    }
}

$active = $urls->pluck('url')->contains(url()->current());

@endphp

@if($urls->pluck('permission')->contains(true))
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin/sales/orders/index')}}">
        <i class="fa fa-link"></i>
        Orders
    </a>
@endif