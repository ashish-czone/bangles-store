@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin/customers/customers/index'),
                            'permission'    =>   Auth::user()->can('accessRule', [\Czone\ECommerce\Customers\Models\Customer::class, \Czone\ECommerce\Customers\CustomersConstants::PERM_CUSTOMERS_VIEW])
                    ]
                ]);

$matches    =  [
                'admin/customers/customers/*'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin/customers/customers/index')}}">
        <i class="fa fa-link"></i>
        Customers
    </a>
@endif