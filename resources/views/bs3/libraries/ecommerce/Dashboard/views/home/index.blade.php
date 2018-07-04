@extends('layouts.app', ['bodyClasses' => 'templateIndex notouch'])
@section('content')
    <div>
        <div id="content-wrapper-parent">
            <div id="content-wrapper">
            {{--{!! block(\Czone\Theme\Banners\Widgets\ThemeBannerWidget::class, 'display') !!}--}}
            <!-- Content -->
                <div id="content" class="clearfix">
                    <section class="content">
                        <div id="col-main" class="clearfix">


                            {!! \Czone\Theme\Themes\ThemeHelper::themePosition('content') !!}

                            {{--{!! view('catalog::blocks.collections_slider') !!}--}}

                            {{--{!! block(\Czone\ECommerce\Catalog\Widgets\LatestProductsWidget::class, 'display', ['options' => ['limit' => 6]]) !!}
                            {!! view('theme::home_banner') !!}--}}

                            {{--{!! view('theme::home_blog') !!}--}}

                           {{-- {!! block(\Czone\ECommerce\Catalog\Widgets\FeaturedProductsWidget::class, 'display', ['options' => ['limit' => 10]]) !!}

                            {!! block(\Czone\Theme\Testimonials\Widgets\TestimonialWidget::class, 'display', ['options' => ['show_image' => true]]) !!}--}}

                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection



