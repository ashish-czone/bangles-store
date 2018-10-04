@if(\Request::input('pdf'))
    @yield('content')
@else
    @auth
    @include('elements.collapsible_sidebar')
    @include('elements.fixed_topbar')
    @endauth
<html>
<head>
    <title>{{config('app.name')}} - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset(theme_url('css/theme.css')) }}" rel="stylesheet"/>
    <link href="{{ asset(theme_url('css/main.css')) }}" rel="stylesheet"/>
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
</head>
<body>
<div class="wrapper">
    @stack('includes')

    <div class="container-fluid">
        @yield('fixed_topbar')
        @if (Session::has('success'))
            <div class="alert alert-success fa">{{ Session::pull('success') }}</div>
        @elseif (Session::has('failure'))
            <div class="alert alert-danger fa">{{ Session::pull('failure') }}</div>
        @endif
        <div class="panel">
        @yield('content')
        </div>
    </div>

</div>

<script>
    var currency_decimals = '{{config('catalog.currency_decimals')}}';
    var currency_position = '{{config('catalog.currency_position')}}';
    var currency_symbol = '{{config('catalog.currency_symbol')}}';
    getFormattedPrice = function(price){
        //price = price.toFixed(parseInt(currency_decimals));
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
<script type="application/javascript" src="{{ asset(theme_url('js/main.js')) }}"></script>
<script>
    jQuery.fn.bstooltip = jQuery.fn.tooltip;
    Vue.prototype.getFormattedPrice = function (price) {
        return getFormattedPrice(price);
    };
</script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script src="{{ asset(theme_url('js/toastr/toastr.min.js')) }}"></script>
<script src="{{asset(theme_url('js/includes.js'))}}"></script>
<?php $jsIncludes = view()->shared('jsIncludes', []); ?>
@foreach($jsIncludes  as $key   =>  $value)
    @if(is_array($value))
        @foreach($value as $v)
            <script src="{{$v}}"></script>
        @endforeach
    @else
        <script src="{{$value}}"></script>
    @endif

@endforeach

@stack('script')
</body>
</html>
@endif