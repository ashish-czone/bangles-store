@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading"><h3>Login Or Register</h3></div>
        <div class="panel-body">
            @if(\Auth::check())
                <p>Hello, {{\Auth::user()->name}}</p>
                <a href="{{route('checkout.onepage', $key)}}">Continue</a>
            @else
                <div class="col-md-12">
                    <h3>Login</h3>
                    @component('customers::auth.elements.login_form')
                    <input type="hidden" name="redirect_url" value="{{Request::input('redirect_url')?:route('checkout.onepage', $key)}}" />
                    @endcomponent
                </div>
                <div class="col-md-12">
                    <h3>Register</h3>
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
