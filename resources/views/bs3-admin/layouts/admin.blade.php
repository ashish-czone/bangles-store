<html>
<head>
    <title>{{config('app.name')}} - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset(theme_url('css/main.css')) }}" rel="stylesheet"/>
    @stack('style')
</head>
<body>
<FlashMessage data-react="FlashMessage"></FlashMessage>
<div class="wrapper">
    @auth('admin')
    @include('theme::elements.collapsible_sidebar')
    @endauth
    <div class="container">
        @auth('admin')
        @include('theme::elements.toggle_sidebar')
        @endauth
        @if (Session::has('success'))
            <div class="alert alert-success fa">{{ Session::pull('success') }}</div>
        @elseif (Session::has('failure'))
            <div class="alert alert-danger fa">{{ Session::pull('failure') }}</div>
        @endif
        @yield('content')
    </div>

</div>
<script src="{{asset('js/tinymce/tinymce.min.js')}}"></script>
<script type="application/javascript" src="{{ asset(theme_url('js/main.js')) }}"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="{{asset('js/includes.js')}}">

</script>
@stack('script')
</body>
</html>