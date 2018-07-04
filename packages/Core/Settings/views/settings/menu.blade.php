@php
    $urls = collect([
                        [
                            'title' =>  'Config',
                            'url'   =>  route('settings.config'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Core\Settings\Models\Setting::class, \Czone\Core\Settings\SettingsConstants::PERM_SETTINGS_VIEW])
                        ],
                        [
                            'title' =>  'Tax Classes',
                            'url'   =>  url('/admin/tax/tax_classes/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Tax\Models\TaxClass::class, \Czone\Tax\TaxesConstants::PERM_TAX_CLASSES_VIEW])
                        ],
                        [
                            'title' =>  'Tax Rules',
                            'url'   =>  url('/admin/tax/tax_rules/index'),
                            'permission'    => Auth::user()->can('accessRule', [\Czone\Tax\Models\TaxRule::class, \Czone\Tax\TaxesConstants::PERM_TAX_CLASSES_VIEW])
                        ],
                        [
                            'title' =>  'Payment Providers',
                            'url'   =>  url('/admin/sales/payment_methods/index'),
                            'permission'    => Auth::user()->can('accessRule', [\Czone\Sales\Models\PaymentMethod::class, \Czone\Sales\SalesConstants::PERM_PAYMENT_METHODS_VIEW])
                        ],
                       /* [
                           'title' =>  'Notification Templates',
                           'url'   =>  url('/admin/notifications/notification_templates/index'),
                           'permission'    => Auth::user()->can('accessRule', [\Czone\Core\Notifications\Models\NotificationTemplate::class, \Czone\Core\Notifications\NotificationsConstants::PERM_NOTIFICATIONS_CONFIGURE])
                        ]*/

                ]);

                $urls = collect([]);
                $matches = [];

               // dd(\Czone\Core\Settings\Settings::getSegments());

                foreach(\Czone\Core\Settings\Settings::getSegments() as $segment)
                {
                    foreach ($segment['params'] as $key=>$param)
                    {
                       if (!Auth::user()->hasPermission($param['permissionAlias']))
                       {
                           continue;
                       }

                       $param['permission'] = true;
                       $urls->push($param);
                    }
                }


                /**
                    matches is getting used by inner urls of pkg eg: add, edit, delete
                */

    $matched    =   false;

    foreach ($urls->pluck('match') as $match)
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#settings" data-toggle="collapse" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-cog"></i>
        Settings
    </a>
    <ul class="{{$active    ||  $matched ? 'in':''}} collapse list-unstyled" id="settings" aria-expanded="{{$active    ||  $matched?'true':'false'}}" style="">

        @foreach($urls as $url)
            @if(!$url['permission'])
                @php continue;  @endphp
            @endif
            <li class="{{url($url['url']) == url()->current() ? 'active' : ''}}">
                <a href="{{url($url['url'])}}">
                    {{$url['title']}}
                </a>
            </li>
        @endforeach

    </ul>
@endif