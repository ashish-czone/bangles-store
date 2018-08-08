@extends('layouts.app', [])
@section('title')
    Forgot Password
@endsection
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">

                {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                        [
                            'title' =>  'Home',
                            'href'  =>  route('home')
                        ],
                        [
                            'title' => 'Forgot Password',
                            'href'  =>  '#'
                        ]
                ]) !!}

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header" class="col-md-24">
                                <h1 id="page-title">Forgot Password</h1>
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
                                            <p class="note">
                                                We will send you an email to reset your password.
                                            </p>
                                            {!! \BsForm::open(['route' => 'customers.forgotPassword']) !!}
                                                <ul id="recover-form" class="list-unstyled clearfix">
                                                    <li class="clearfix"></li>
                                                    <li id="recover_email" class="col-md-21">
                                                        <label class="control-label">Email Address <span class="req">*</span></label>
                                                        <input type="email" value="" name="email" id="recover-email" class="form-control" required>
                                                        @include('elements.form_element_error', ['attribute' => 'email'])
                                                    </li>
                                                    <li class="col-md-21 unpadding-top">
                                                        <ul class="login-wrapper list-unstyled">
                                                            <li>
                                                                <a class="action" href="{{route('customers.login')}}">Return to login?</a>
                                                                or <a class="return" href="{{route('home')}}">Return to store</a>
                                                            </li>
                                                            <li>
                                                                <button class="btn btn-1" type="submit">Submit</button>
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