<html>
<head>
    <title>App Name - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet"/>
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
        @endif
        @yield('content')
    </div>

</div>
<script src="//tinymce.cachefly.net/4.2/tinymce.min.js"></script>
<script type="application/javascript" src="{{ asset('js/admin.js') }}"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
    $(function ($) {
        $('.autocomplete').each(function () {
            var options = $(this).data();
            if(options['response']){
                options.response = window[options['response']];
            }
            let ac = $(this).autocomplete(options);
            if(options['renderItem']){
                ac.data("ui-autocomplete")._renderItem = window[options['renderItem']];
            }


        })
    })
</script>
@stack('script')
</body>
</html>