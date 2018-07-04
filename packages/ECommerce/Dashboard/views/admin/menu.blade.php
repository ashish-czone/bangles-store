@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin'),
                            'permission'    =>   true
                    ]
                ]);

$matches    =  [
                '/admin'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin')}}">
        <i class="fa fa-home"></i>
        Dashboard
    </a>
@endif