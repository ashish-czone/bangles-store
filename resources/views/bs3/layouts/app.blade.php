@include('elements.back_to_top')
@include('catalog::blocks.quick_shop_modal')
@php
    if(config('theme.logo')){
        $logo = \Czone\Core\Media\Models\Media::find(config('theme.logo'));
    }
    $faviconId = config('theme.favicon');
    if($faviconId){
        $favicon = \Czone\Core\Media\Models\Media::find($faviconId);
    }
@endphp
@include('elements.header')
<!doctype html>
<!--[if IE 8 ]>    <html lang="en" class="no-js ie8"> <![endif]-->
<!--[if (gt IE 9)|!(IE)]><!--> <html lang="en" class="no-js"> <!--<![endif]-->
<head>
    <title>{{config('app.name')}}- @yield('title', config('app.metafields_title'))</title>

    <!-- Google Analytics -->
    @if(config('google.analytics_key'))
    <script>
        (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
                    (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
                m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
        })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

        ga('create', '{{config('google.analytics_key')}}', 'auto');
        ga('send', 'pageview');
    </script>
    @endif
    <!-- End Google Analytics -->

    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="title" content="{{isset($meta_title)?$meta_title:config('app.metafields_title')}}"/>
    <meta name="description" content="{{isset($meta_description)?$meta_description:config('app.metafields_description')}}"/>
    <meta name="keywords" content="{{isset($meta_keywords)?$meta_keywords:config('app.metafields_keywords')}}"/>
    @if(isset($favicon) && !$favicon->isEmpty())
    <link rel="icon" href="{{$favicon->first()->file}}" type="image/x-icon" />
    @endif

    <link href="{{ asset( theme_url('css/font.css')) }}" rel='stylesheet' type='text/css'>

    <link href="{{ asset( theme_url('css/font-awesome.min.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/jquery.camera.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/jquery.fancybox-buttons.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/cs.animate.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/application.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/swatch.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/jquery.owl.carousel.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/jquery.bxslider.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/bootstrap.min.3x.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/cs.bootstrap.3x.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/cs.global.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/cs.style.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset( theme_url('css/cs.media.3x.css')) }}" rel="stylesheet" type="text/css" media="all">
    <link href="{{ asset(theme_url('js/toastr/toastr.min.css')) }}" rel="stylesheet"/>

    <?php $cssIncludes = view()->shared('cssIncludes', []) ?>
    @foreach($cssIncludes  as $key   =>  $value)
        @if(is_array($value))
            @foreach($value as $v)
                <link href="{{$v}}" rel="stylesheet" />
            @endforeach
        @else
            <link href="{{$value}}" rel="stylesheet" />
        @endif

    @endforeach

    @stack('style')
    <script>
        var currency_decimals = '{{config('app.currency_decimals')}}';
        var currency_position = '{{config('app.currency_position')}}';
        var currency_symbol = '{{config('app.currency_symbol')}}';
        getFormattedPrice = function(price){
            //price = price.toFixed(currency_decimals);
            price = parseFloat(price).toFixed(currency_decimals);
            if(currency_position == 'left'){
                price = currency_symbol+price;
            }else if(currency_position == 'right'){
                price = price+currency_symbol;
            }else if(currency_position == 'left_space'){
                price = currency_symbol+' '+price;
            }else if(currency_position == 'right_space'){
                price = price+' '+currency_symbol;
            }else{
                price = currency_symbol+price;
            }
            return price;
        }
    </script>
    <script src="{{ asset( theme_url('js/main.js')) }}" type="text/javascript"></script>
    <script src="{{ asset( theme_url('js/jquery-1.9.1.min.js')) }}" type="text/javascript"></script>
    <script>
        Vue.prototype.getFormattedPrice = function (price) {
            return getFormattedPrice(price);
        };
    </script>


</head>
<body class="{{isset($bodyClasses)?$bodyClasses:''}}">
@yield('header')
<div>
    @auth('admin')
        <div class="alert alert-warning">
            You are logged in as Admin: Hello
            &nbsp;&nbsp;
            <a href="{{route('admin.index')}}">Dashboard</a>
        </div>
    @endauth

    @if (Session::has('success'))
        <div class="alert alert-success">{{ Session::pull('success') }}</div>
    @endif
    @if (Session::has('failure'))
        <div class="alert alert-danger">{{ Session::pull('failure') }}</div>
    @endif

    @yield('content')

</div>

@component('elements.footer')
@endcomponent

@component('elements.popup')
@endcomponent
@yield('back_to_top')
@stack('element')

<script  src="{{ asset( theme_url('js/jquery.owl.carousel.min.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/jquery.imagesloaded.min.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/bootstrap.min.3x.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/jquery.easing.1.3.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/jquery.camera.min.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/cookies.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/modernizr.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/application.js')) }}" type="text/javascript"></script>

<script  src="{{ asset( theme_url('js/jquery.bxslider.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/skrollr.min.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/jquery.fancybox-buttons.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/jquery.zoom.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/cs.script.js')) }}" type="text/javascript"></script>
<script  src="{{ asset( theme_url('js/cs.global.js')) }}" type="text/javascript"></script>
<script  src="{{ asset(theme_url('js/toastr/toastr.min.js')) }}"></script>
<script  src="{{ asset('js/includes.js') }}"></script>
<?php $jsIncludes = view()->shared('jsIncludes', []); ?>
@foreach($jsIncludes  as $key   =>  $value)
    @if(is_array($value))
        @foreach($value as $v)
            <script  src="{{$v}}"></script>
        @endforeach
    @else
        <script  src="{{$value}}"></script>
    @endif

@endforeach

@stack('script')
<script>
    $(function () {
        setTimeout(function () {
            $('.alert').fadeOut(400);
        }, 3000)

    })
</script>
</body>