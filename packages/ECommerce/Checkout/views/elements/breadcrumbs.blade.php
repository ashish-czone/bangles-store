@if (count($breadcrumbs))

    @php
        $session = Request::route('key')?Session::get(Request::route('key')):[]
    @endphp

    <ol class="breadcrumb">
        @foreach ($breadcrumbs as $breadcrumb)

            @if ($breadcrumb->url && $breadcrumb->url !== \URL::current() && is_array($session) && array_key_exists('shippingAddress', $session))
                <li><a href="{{ $breadcrumb->url }}">{{ $breadcrumb->title }}</a></li>
            @else
                <li class="active">{{ $breadcrumb->title }}</li>
            @endif

        @endforeach
    </ol>

@endif
