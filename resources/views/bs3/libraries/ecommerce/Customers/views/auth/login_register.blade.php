@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            @if(\Auth::check())
                <p>{{ __('Hello') }}, {{\Auth::user()->name}}</p>
                <a href="{{route('checkout.onepage', $key)}}">{{ __('Continue') }}</a>
            @else
                <div class="col-md-12">
                    <h3>{{ __('Login') }}</h3>
                    @component('customers::auth.elements.login_form')
                        <input type="hidden" name="redirect_url" value="{{Request::input('redirect_url')?:route('checkout.onepage', $key)}}" />
                    @endcomponent
                </div>
                <div class="col-md-12">
                    <h3>{{ __('Register') }}</h3>
                    @component('customers::auth.elements.register_form')
                        <input type="hidden" name="redirect_url" value="{{Request::input('redirect_url')?:route('checkout.onepage', $key)}}" />
                    @endcomponent
                </div>
            @endif
        </div>
    </div>


@endsection

@section('script')
    <script>

    </script>
@endsection
