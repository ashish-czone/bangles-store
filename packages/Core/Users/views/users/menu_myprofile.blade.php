@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin/users/users/userprofile'),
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin/users/users/userprofile')}}">
        <i class="fa fa-user"></i>
        My Profile
    </a>
@endif