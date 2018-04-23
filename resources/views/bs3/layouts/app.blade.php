<html>
<head>
    <title>{{config('app.name')}} - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="description" content="{{isset($meta_description)?$meta_description:''}}"/>
    <link href="{{ asset( theme_url('css/main.css')) }}" rel="stylesheet"/>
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
    @stack('style')
</head>
<body>
@include('elements.topmenu_hover')

<div class="container">
    @if(isset($show_promo_strip))
        @include('elements.promo_strip')
    @endif
    @yield('breadcrumbs')
</div>
<div>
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
@component('elements.back_to_top')
@endcomponent
<script type="application/javascript" src="{{ asset( theme_url('js/main.js')) }}"></script>
<script src="{{ asset( theme_url('js/jquery-1.9.1.min.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/jquery.imagesloaded.min.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/bootstrap.min.3x.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/jquery.easing.1.3.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/jquery.camera.min.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/cookies.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/modernizr.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/application.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/jquery.owl.carousel.min.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/jquery.bxslider.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/skrollr.min.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/jquery.fancybox-buttons.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/jquery.zoom.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/cs.script.js')) }}" type="text/javascript"></script>
<script src="{{ asset( theme_url('js/cs.global.js')) }}" type="text/javascript"></script>
<script src="{{asset('js/includes.js')}}"></script>
@stack('script')
</body>
</html>