<html>
<head>
    <title>{{config('app.name')}} - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <meta name="description" content="{{isset($meta_description)?$meta_description:''}}"/>
    <link href="{{ asset( theme_url('css/main.css')) }}" rel="stylesheet"/>
    @stack('style')
</head>
<body>
@include('elements.topmenu_hover')
<div class="container">
    <div class="promo-strip">
        <div class="promo-strip-item">
            Amazing styles
        </div>
        <div class="promo-strip-item">
            Cash on Delivery
        </div>
        <div class="promo-strip-item">
            Amazing styles
        </div>
    </div>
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
<script src="{{asset('js/includes.js')}}"></script>
@stack('script')
</body>
</html>