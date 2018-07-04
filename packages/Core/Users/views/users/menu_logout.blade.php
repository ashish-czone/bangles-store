@php

    $urls   =   collect([
                    [
                            'url'   =>  route('user.logout'),
                            'permission'    =>   true
                    ]
                ]);

$matches    =  [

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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{route('user.logout')}}">
        <i class="fa fa-sign-out"></i>Logout
    </a>
@endif