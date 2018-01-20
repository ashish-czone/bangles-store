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
    @auth('admin')
    @include('theme::elements.collapsible_sidebar')
    @endauth
    <div class="container">
        @auth('admin')
        @include('theme::elements.toggle_sidebar')
        @endauth
        @if (Session::has('success'))
            <div class="alert alert-success">{{ Session::pull('success') }}</div>
        @endif
        @yield('content')
    </div>

</div>
<script src="//tinymce.cachefly.net/4.2/tinymce.min.js"></script>
<script type="application/javascript" src="{{ asset('js/admin.js') }}"></script>

@stack('scripts')
</body>
</html>