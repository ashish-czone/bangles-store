<?php
/***
    NOT IN USE NOW, MENU IS GETTING DISPLAY DYNAMICALLY, MENUS CLASS
 **/
$menuItems = collect([
        [
                'title' => 'Home',
                'glyphiconClass'    =>  'glyphicon-home',
                'url' => url('/admin')
        ],
        [
                'title' => 'Products',
                'glyphiconClass'    =>  'glyphicon-duplicate',
                'children' => collect([
                        [
                                'title' => 'Products',
                                'url' => url('/admin/catalog/products/index'),
                                'match' =>  'admin/catalog/products/*'
                        ],
                        [
                                'title' => 'Categories',
                                'url' => url('/admin/catalog/product_categories/index'),
                                'match' =>  'admin/catalog/product_categories/*'
                        ],
                        [
                                'title' => 'Attributes',
                                'url' => url('/admin/attributes/attributes/index'),
                                'match' =>  'admin/attributes/attributes/*'
                        ],
                        [
                                'title' => 'Tags',
                                'url' => url('/admin/tags/tags/index'),
                                'match' =>  'admin/tags/tags/*'
                        ],
                ])
        ],
        [
                'title' =>  'Orders',
                'glyphiconClass'    =>  'glyphicon-link',
                'url'   =>  url('/admin/sales/orders/index')
        ],
        [
                'title' =>  'Customers',
                'glyphiconClass'    =>  'glyphicon-link',
                'url'   =>  url('/admin/customers/customers/index')
        ],
        [
                'title' =>  'Marketing',
                'glyphiconClass'    =>  'glyphicon-link',
                'children' => collect([
                        [
                                'title' => 'Newsletter Templates',
                                'url' => url('/admin/newsletters/newsletter_templates/index'),
                                'match' =>  'admin/newsletters/newsletter_templates/*'
                        ],
                        [
                                'title' => 'Newsletter Subscribers',
                                'url' => url('/admin/newsletters/newsletter_subscribers/index'),
                                'match' =>  'admin/newsletters/newsletter_subscribers/*'
                        ],
                        [
                                'title' => 'Newsletter Queues',
                                'url' => url('/admin/newsletters/newsletter_queues/index'),
                                'match' =>  'admin/newsletters/newsletter_queues/*'
                        ]
                ])
        ]
    ,
        [
                'title' =>  'CMS',
                'glyphiconClass'    =>  'glyphicon-duplicate',
                'children'  =>  collect([
                        [
                                'title' =>  'Pages',
                                'url'   =>  url('/admin/cms/pages/index'),
                                'match' =>  'admin/cms/pages/*'
                        ]
                ])
        ],
        [
                'title' =>  'Themes',
                'glyphiconClass'    =>  'glyphicon-link',
                'children'  =>  collect([
                        [
                                'title' =>  'Widgets',
                                'url'   =>  url('/admin/widgets/widgets/index'),
                                'match' =>  'admin/widgets/widgets/*'
                        ],
                        /*[
                                'title' =>  'Menus',
                                'url'   =>  url('/admin/menus/menus/index')
                        ],*/
                        [
                                'title' =>  'Banners',
                                'url'   =>  url('/admin/banners/theme_banners/index'),
                                'match' =>  'admin/banners/theme_banners/*'
                        ]
                ])
        ],

        [
                'title' =>  'Users',
                'glyphiconClass'    =>  'glyphicon-user',
                'children'  =>  collect([
                        [
                                'title' =>  'Users',
                                'url'   =>  url('/admin/users/users/index')
                        ],
                        [
                                'title' =>  'User Roles',
                                'url'   =>  url('/admin/roles/roles/index?type='.\Czone\Core\Users\Models\User::ROLE_TYPE),
                                'match' =>  'admin/roles/roles/*'
                        ],
                ]),


        ],
        [
                'title' =>  'My Profile',
                'glyphiconClass'    =>  'glyphicon-link',
                'url'   =>  url('/admin/users/users/userprofile')
        ],
        [
                'title' =>  'Tasks',
                'glyphiconClass'    =>  'glyphicon-link',
                'url'   =>  url('/admin/tasks/tasks/index')
        ],


        [
                'title' =>  'Settings',
                'glyphiconClass'    =>  'glyphicon-cog',
                'children'  =>  collect([
                        [
                                'title' =>  'Config',
                                'url'   =>  url('/admin/settings/settings/edit')
                        ],
                        [
                                'title' =>  'Tax Classes',
                                'url'   =>  url('/admin/tax/tax_classes/index'),
                                'match' =>  'admin/tax/tax_classes/*'
                        ],
                        [
                                'title' =>  'Tax Rules',
                                'url'   =>  url('/admin/tax/tax_rules/index'),
                                'match' =>  'admin/tax/tax_rules/*'
                        ],
                        [
                                'title' =>  'Payment Providers',
                                'url'   =>  url('/admin/sales/payment_methods/index'),
                                'match' =>  'admin/sales/payment_methods/*'
                        ]
                    ,
                        [
                                'title' =>  'Notification Templates',
                                'url'   =>  url('/admin/notifications/notification_templates/index'),
                                'match' =>  'admin/notifications/notification_templates/*'
                        ]
                ])
        ],
        [
                'title' =>  'Logout',
                'glyphiconClass'    =>  'glyphicon-log-out',
                'url'   =>  route('user.logout')
        ],

]);

?>

{!! Auth::check()?\Czone\Theme\Menus\Menus::render():'' !!}

<!-- Sidebar Links -->
{{--
<ul class="list-unstyled components">
    @foreach($menuItems as $menuItem)
        @if(!isset($menuItem['children']))
            <li>
                <a href="{{$menuItem['url']}}">
                    <i class="glyphicon {{isset($menuItem['glyphiconClass'])?$menuItem['glyphiconClass']:''}}"></i>
                    {{$menuItem['title']}}
                </a>
            </li>

        @else
            @php
            $urls = $menuItem['children']->pluck('url');
            $matches    =   $menuItem['children']->pluck('match');

            $matched    =   false;

            foreach ($matches as $match)
            {
                if(is_string($match) && \Request::is($match))
                {
                     $matched   =   true;
                     break;
                }
            }

            $active = $urls->contains(url()->current());

            @endphp
        <li class="{{$active    ||  $matched?'active':''}}">
            <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#{{str_slug($menuItem['title'])}}Submenu" data-toggle="collapse" aria-expanded="false">
                <i class="glyphicon {{isset($menuItem['glyphiconClass'])?$menuItem['glyphiconClass']:''}}"></i>
                {{$menuItem['title']}}
            </a>
            <ul class="{{$active    ||  $matched?'in':''}} collapse list-unstyled" id="{{str_slug($menuItem['title'])}}Submenu">
                @foreach($menuItem['children'] as $child)
                    <li class="{{$child['url'] == url()->current() || (isset($child['match']) && is_string($child['match']) && \Request::is($child['match']))?'active':''}}">
                        <a href="{{$child['url']}}">
                @if($child['url'] == url()->current() || (isset($child['match']) && is_string($child['match']) && \Request::is($child['match'])))
                            <b>{{$child['title']}}</b>
                    @else
                        {{$child['title']}}
                    @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </li>
        @endif
    @endforeach
</ul>--}}
