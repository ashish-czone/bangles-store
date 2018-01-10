<html>
<head>
    <title>App Name - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet"/>
    @stack('styles')
</head>
<body>
<FlashMessage data-react="FlashMessage"></FlashMessage>
<div class="wrapper">
    @include('theme::elements.collapsible_sidebar')
    <div class="container">
        @include('theme::elements.toggle_sidebar')
        @yield('content')
    </div>

</div>
<script type="application/javascript" src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>