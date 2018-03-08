<?php

$menuItems = collect([
        [
                'title' => 'Home',
                'glyphiconClass'    =>  'glyphicon-home',
                'url' => url('/admin/catalog/products/index')
        ],
        [
                'title' => 'Products',
                'glyphiconClass'    =>  'glyphicon-duplicate',
                'children' => collect([
                        [
                                'title' => 'Products',
                                'url' => url('/admin/catalog/products/index')
                        ],
                        [
                                'title' => 'Categories',
                                'url' => url('/admin/catalog/product_categories/index')
                        ],
                        [
                                'title' => 'Attributes',
                                'url' => url('/admin/attributes/attributes/index')
                        ],
                        [
                                'title' => 'Tags',
                                'url' => url('/admin/tags/tags/index')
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
                'url'   =>  url('/admin/users/customers/index')
        ],
        [
                'title' =>  'Marketing',
                'glyphiconClass'    =>  'glyphicon-link',
                'children' => collect([
                        [
                                'title' => 'Newsletter Templates',
                                'url' => url('/admin/newsletters/newsletter_templates/index')
                        ],
                        [
                                'title' => 'Newsletter Subscribers',
                                'url' => url('/admin/newsletters/newsletter_subscribers/index')
                        ],
                        [
                                'title' => 'Newsletter Queues',
                                'url' => url('/admin/newsletters/newsletter_queues/index')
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
                                'url'   =>  url('/admin/cms/pages/index')
                        ]
                ])
        ],
        [
                'title' =>  'Themes',
                'glyphiconClass'    =>  'glyphicon-link',
                'children'  =>  collect([
                        [
                                'title' =>  'Widgets',
                                'url'   =>  url('/admin/widgets/widgets/index')
                        ],
                        /*[
                                'title' =>  'Menus',
                                'url'   =>  url('/admin/menus/menus/index')
                        ],*/
                        [
                                'title' =>  'Banners',
                                'url'   =>  url('/admin/banners/theme_banners/index')
                        ]
                ])
        ],

        [
                'title' =>  'Users',
                'glyphiconClass'    =>  'glyphicon-link',
                'url'   =>  url('/admin/users/users/index')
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
                                'url'   =>  url('/admin/tax/tax_classes/index')
                        ],
                        [
                                'title' =>  'Tax Rules',
                                'url'   =>  url('/admin/tax/tax_rules/index')
                        ],
                        [
                                'title' =>  'Payment Providers',
                                'url'   =>  url('/admin/sales/payment_methods/index')
                        ]
                    ,
                        [
                                'title' =>  'Notification Templates',
                                'url'   =>  url('/admin/notifications/notification_templates/index')
                        ]
                ])
        ],
        [
                'title' =>  'Logout',
                'glyphiconClass'    =>  'glyphicon-log-out',
                'url'   =>  route('admin.getLogout')
        ],

]);
?>
<!-- Sidebar Links -->
<ul class="list-unstyled components">
    @foreach($menuItems as $menuItem)
        @if(!isset($menuItem['children']))
            <li>
                <a href="{{url('/admin/sales/orders/index')}}">
                    <i class="glyphicon {{isset($menuItem['glyphiconClass'])?$menuItem['glyphiconClass']:''}}"></i>
                    {{$menuItem['title']}}
                </a>
            </li>

        @else
            @php
            $urls = $menuItem['children']->pluck('url');

            $active = $urls->contains(url()->current());

            @endphp
        <li class="{{$active?'active':''}}">
            <a class="{{$active?'':'collapsed'}}" href="#{{str_slug($menuItem['title'])}}Submenu" data-toggle="collapse" aria-expanded="false">
                <i class="glyphicon {{isset($menuItem['glyphiconClass'])?$menuItem['glyphiconClass']:''}}"></i>
                {{$menuItem['title']}}
            </a>
            <ul class="{{$active?'in':''}} collapse list-unstyled" id="{{str_slug($menuItem['title'])}}Submenu">
                @foreach($menuItem['children'] as $child)
                    <li>
                @if($child['url'] == url()->current())
                    <span style="color: #333333;padding: 10px;font-size:1.1em"><b>{{$child['title']}}</b></span>
                    @else
                        <a href="{{$child['url']}}">{{$child['title']}}</a>
                    @endif
                    </li>
                @endforeach
            </ul>
        </li>
        @endif
    @endforeach
</ul>