@php
    $urls = collect([
                        [
                            'title' =>  'Widgets',
                            'url'   =>  url('/admin/widgets/widgets/index'),
                            'permission' => Auth::user()->can('accessRule', [\Czone\Theme\Widgets\Models\Widget::class, \Czone\Theme\Widgets\WidgetsConstants::PERM_WIDGETS_VIEW])
                        ],
                        [
                            'title' =>  'Banners',
                            'url'   =>  url('/admin/banners/theme_banners/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Theme\Banners\Models\ThemeBanner::class, \Czone\Theme\Banners\BannersConstants::PERM_BANNERS_VIEW])
                        ],
                        [
                            'title' =>  'Menus',
                            'url'   =>  url('/admin/menus/menus/index'),
                            'permission' => Auth::user()->can('accessRule', [\Czone\Theme\Menus\Models\Menu::class, \Czone\Theme\Menus\MenuConstants::PERM_CREATE_VIEW])
                        ],

                        [
                            'title' =>  'Testimonials',
                            'url'   =>  url('/admin/testimonials/testimonials/index'),
                            'permission'=> Auth::user()->can('accessRule', [\Czone\Theme\Testimonials\Models\Testimonial::class, \Czone\Theme\Testimonials\TestimonialConstants::PERM_TESTIMONIAL_VIEW])
                        ],


                       /* [
                            'title' =>  'Parallax Banner',
                            'url'   =>  url('/admin/parallax_banners/parallax_banners/index'),
                            'permission'    =>  Auth::user()->can('accessRule',[ \Czone\Theme\ParallaxBanners\Models\ParallaxBanner::class, \Czone\Theme\ParallaxBanners\ParallaxBannerConstants::PERM_PARALLAX_BANNERS_VIEW])
                        ]*/

                ]);

                /**
                    matches is getting used by inner urls of pkg eg: add, edit, delete
                */

    $matches    =  [
                        'admin/banners/theme_banners/*',
                        'admin/widgets/widgets/*',
                        'admin/menus/menus/*',
                        '/admin/testimonials/testimonials/*',
                        /*'admin/parallax_banners/parallax_banners/*'*/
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#theme" data-toggle="collapse" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-clone"></i>
        Theme
    </a>
    <ul class="{{$active    ||  $matched ? 'in':''}} collapse list-unstyled" id="theme" aria-expanded="{{$active    ||  $matched?'true':'false'}}" style="">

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