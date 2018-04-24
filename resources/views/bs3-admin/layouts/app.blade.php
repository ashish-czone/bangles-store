<html>
<head>
    <title>{{config('app.name')}} - @yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset(theme_url('css/main.css')) }}" rel="stylesheet"/>
    <?php $cssIncludes = view()->shared('cssIncludes', []) ?>
    @foreach($cssIncludes  as $key   =>  $value)
        <link href="{{$value}}" rel="stylesheet" />
    @endforeach
    @stack('style')
</head>
<body>
<FlashMessage data-react="FlashMessage"></FlashMessage>
<div class="wrapper">
    @auth('admin')
    @include('elements.collapsible_sidebar')
    @endauth
    <div class="container">
        @auth('admin')
        @include('elements.toggle_sidebar')
        @endauth
        @if (Session::has('success'))
            <div class="alert alert-success fa">{{ Session::pull('success') }}</div>
        @elseif (Session::has('failure'))
            <div class="alert alert-danger fa">{{ Session::pull('failure') }}</div>
        @endif
        @yield('content')
    </div>

</div>


<script type="application/javascript" src="{{ asset(theme_url('js/main.js')) }}"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="{{asset('js/includes.js')}}"></script>
<?php $jsIncludes = view()->shared('jsIncludes', []); ?>
@foreach($jsIncludes  as $key   =>  $value)
    <script src="{{$value}}"></script>
@endforeach

@stack('script')
</body>
</html>