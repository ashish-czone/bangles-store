@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin/notifications/notification_templates/index'),
                            'permission'    =>   Auth::user()->can('accessRule', [\Czone\Core\Notifications\Models\Notification::class, \Czone\Core\Notifications\NotificationsConstants::PERM_NOTIFICATION_TEMPLATES_VIEW])
                    ]
                ]);

$matches    =  [
                'admin/notifications/notification_templates/*'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin/notifications/notification_templates/index')}}">
        <i class="fa fa-envelope"></i>
        Notification Templates
    </a>
@endif