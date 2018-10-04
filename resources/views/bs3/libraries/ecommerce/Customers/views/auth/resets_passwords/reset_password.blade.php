@extends('layouts.app', [])
@section('title')
    {{ __('Reset Password') }}
@endsection
@section('content')
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">

                {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                        [
                            'title' =>  __('Home'),
                            'href'  =>  route('home')
                        ],
                        [
                            'title' => __('Reset Password'),
                            'href'  =>  '#'
                        ]
                ]) !!}

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header" class="col-md-24">
                                <h1 id="page-title">{{ __('Reset Password') }}</h1>
                            </div>
                            <div id="col-main" class="col-md-24 register-page clearfix">
                                <div class="row checkout-form">
                                    <div class="col-md-24 row-left">
                                        <!-- Password Recovery -->
                                        <div id="recover-password">
                                            <div class="checkout-title">
                                                {{--<span class="general-title">Reset Password</span>
                                                <span class="line"></span>--}}
                                            </div>

                                            {!! \BsForm::open(['route' => ['customers.postResetPassword', $code]]) !!}
                                            <ul id="recover-form" class="list-unstyled clearfix">
                                                <li class="clearfix"></li>
                                                <li id="recover_email" class="col-md-21">
                                                    {!! \BsForm::password('password' , ['html' => __('Password').' <span class="required">*</span>']) !!}
                                                </li>
                                                <li class="col-md-21">
                                                    {!! \BsForm::password('password_confirmation', ['html' => __('Confirm Password').' <span class="required">*</span>']) !!}
                                                </li>
                                                <li class="col-md-21 unpadding-top">
                                                    <ul class="login-wrapper list-unstyled">
                                                        <li>
                                                            <a class="action" href="{{route('customers.login')}}">{{ __('Return to login') }}?</a>
                                                            {{ __('or') }} <a class="return" href="{{route('home')}}">{{ __('Return to store') }}</a>
                                                        </li>
                                                        <li>
                                                            <button class="btn btn-1" type="submit">{{ __('Submit') }}</button>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                            {!! BsForm::close() !!}
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
@endsection
@push('script')
<script>
    var submitForm = (evt) => {
        evt.preventDefault();
        axios.post(evt.target.action, $(evt.target).serialize())
            .then(function (response) {
                console.log(response);
            })
            .catch(function (error) {
                console.log(error);
            });
    }

</script>
@endpush