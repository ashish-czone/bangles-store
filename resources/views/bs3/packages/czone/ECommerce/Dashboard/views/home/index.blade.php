@extends('layouts.app', ['show_promo_strip' => 1])
@section('content')

    <div class="templateIndex notouch">
        <div id="content-wrapper-parent">
            <div id="content-wrapper">
            {!! \Czone\Theme\Themes\ThemeHelper::themePosition('content') !!}
            <!-- Content -->
                <div id="content" class="clearfix">
                    <section class="content">
                        <div id="col-main" class="clearfix">
                            {!! view('catalog::blocks.collections_slider') !!}
                            {!! block(\Czone\ECommerce\Catalog\Widgets\FeaturedProductsWidget::class, 'display', ['options' => ['limit' => 10]]) !!}
                            {!! block(\Czone\ECommerce\Catalog\Widgets\LatestProductsWidget::class, 'display', ['options' => ['limit' => 6]]) !!}
                            {!! view('theme::home_banner') !!}
                            {!! view('theme::home_blog') !!}
                            {!! view('theme::home_partners') !!}
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
@endsection
