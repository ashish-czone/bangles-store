@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
    {{ __('Login') }}
@endsection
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
                          'title' => __('Login'),
                          'href'  =>  '#'
                      ]
              ]) !!}

            <section class="content">
                <div class="container">
                    <div class="row">
                        <div id="page-header" class="col-md-24">
                            <h1 id="page-title">{{ __('Login') }}</h1>
                        </div>
                        <div id="col-main" class="col-md-24 register-page clearfix">
                            <div class="row checkout-form">
                                <div class="col-md-12 row-left">
                                    <!-- Customer Account Login -->
                                    <div id="customer-login">
                                        <div class="checkout-title">
                                            <span class="general-title">{{ __('Customer Login') }}</span>

                                            <span>{{session('message')}}</span>
                                        </div>
                                            {!! \BsForm::open(['route' => 'customers.postLogin', 'id' =>"customer_login"]) !!}

                                        @if($errors->has('login') || $errors->has('password'))
                                            <div class="col-md-21 login-alert ">
                                                <div class="alert alert-danger">
                                                    <button type="button" class="close btooltip" data-toggle="tooltip" data-placement="top" title="" data-dismiss="alert" data-original-title="Close">×</button>
                                                    <div class="errors">
                                                        <ul>
                                                            @if($errors->has('login'))
                                                                <li>{{$errors->first('login')}}</li>
                                                            @endif
                                                            @if($errors->has('password'))
                                                                <li>{{$errors->first('password')}}</li>
                                                            @endif
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif



                                            <ul id="login-form" class="list-unstyled">
                                                <li class="clearfix"></li>
                                                <li id="login_email" class="col-md-21">
                                                    <label class="control-label" for="customer_email">{{ __('Email Address') }} <span class="req">*</span></label>
                                                    <input type="email" value="" name="login" id="customer_email" class="form-control">

                                                </li>
                                                <li class="clearfix"></li>
                                                <li id="login_password" class="col-md-21">
                                                    <label class="control-label" for="customer_password">{{ __('Password') }} <span class="req">*</span></label>
                                                    <input type="password" value="" name="password" id="customer_password" class="form-control password">
                                                </li>
                                                <li class="col-md-21 unpadding-top">
                                                    <ul class="login-wrapper list-unstyled">
                                                        <li>
                                                            <button class="btn" type="submit">{{ __('Login') }}</button>
                                                        </li>
                                                        <li>
                                                            <a class="action" href="{{route('customers.forgotPasswordForm')}}">{{ __('Forgot your password') }}?</a>
                                                        </li>
                                                        <li>
                                                            {{ __('or') }} <a class="return" href="{{route('customers.register')}}">{{ __('Create Account') }}</a>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        {{BsForm::close()}}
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