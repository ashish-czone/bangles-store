<html>
<head>
    <title>{{config('app.name')}} - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="description" content="{{isset($meta_description)?$meta_description:''}}"/>
    <link href="{{ asset( theme_url('css/main.css')) }}" rel="stylesheet"/>
    <link href="./assets/stylesheets/font.css" rel='stylesheet' type='text/css'>

    <link href="./assets/stylesheets/font-awesome.min.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/jquery.camera.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/jquery.fancybox-buttons.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/cs.animate.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/application.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/swatch.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/jquery.owl.carousel.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/jquery.bxslider.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/bootstrap.min.3x.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/cs.bootstrap.3x.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/cs.global.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/cs.style.css" rel="stylesheet" type="text/css" media="all">
    <link href="./assets/stylesheets/cs.media.3x.css" rel="stylesheet" type="text/css" media="all">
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
<div class="container">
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
<script src="./assets/javascripts/jquery-1.9.1.min.js" type="text/javascript"></script>
<script src="./assets/javascripts/jquery.imagesloaded.min.js" type="text/javascript"></script>
<script src="./assets/javascripts/bootstrap.min.3x.js" type="text/javascript"></script>
<script src="./assets/javascripts/jquery.easing.1.3.js" type="text/javascript"></script>
<script src="./assets/javascripts/jquery.camera.min.js" type="text/javascript"></script>
<script src="./assets/javascripts/cookies.js" type="text/javascript"></script>
<script src="./assets/javascripts/modernizr.js" type="text/javascript"></script>
<script src="./assets/javascripts/application.js" type="text/javascript"></script>
<script src="./assets/javascripts/jquery.owl.carousel.min.js" type="text/javascript"></script>
<script src="./assets/javascripts/jquery.bxslider.js" type="text/javascript"></script>
<script src="./assets/javascripts/skrollr.min.js" type="text/javascript"></script>
<script src="./assets/javascripts/jquery.fancybox-buttons.js" type="text/javascript"></script>
<script src="./assets/javascripts/jquery.zoom.js" type="text/javascript"></script>
<script src="./assets/javascripts/cs.script.js" type="text/javascript"></script>
<script src="./assets/javascripts/cs.global.js" type="text/javascript"></script>
<script src="{{asset('js/includes.js')}}"></script>
@stack('script')
</body>
</html>