@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin/product_import/import/index'),
                            'permission'    =>   Auth::user()->can('products.import')
                    ]
                ]);

$matches    =  [
                'admin/product_import/import/'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin/product_import/import/index')}}">
        <i class="fa fa-upload"></i>
        Product Import
    </a>
@endif