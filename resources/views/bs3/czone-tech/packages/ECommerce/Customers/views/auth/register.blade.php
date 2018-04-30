@extends('layouts.app', [['bodyClasses' => 'templateIndex notouch']])
@section('title')
    {{'Register'}}
@endsection
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">

                <div id="breadcrumb" class="breadcrumb">
                    <div itemprop="breadcrumb" class="container">
                        <div class="row">
                            <div class="col-md-24">
                                <a href="./index.html" class="homepage-link" title="Back to the frontpage">Home</a>
                                <span>/</span>
                                <span class="page-title">Create Account</span>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header" class="col-md-24">
                                <h1 id="page-title">Register</h1>
                            </div>
                            <div id="col-main" class="col-md-24 register-page clearfix">
                                {!! \BsForm::open(['route' => 'customer.postRegister', 'onsubmit' => 'javascript:submitForm(event)']) !!}
                                    <ul id="register-form" class="row list-unstyled">
                                        <li id="first_namef">
                                            <label class="control-label" for="first_name">Name <span class="req">*</span></label>
                                            <input name="name" id="first_name" class="form-control" type="text">
                                            @if($errors->has('name'))
                                                <span class="help-block danger">{{$errors->first('name')}}</span>
                                            @endif
                                        </li>
                                        <li class="clearfix"></li>
                                        <li id="email" class="">
                                            <label class="control-label" for="email">Your Email <span class="req">*</span></label>
                                            <input name="registration[email]" id="email" class="form-control " type="email">
                                            @if($errors->has('registration.email'))
                                                <span class="help-block danger">{{$errors->first('registration.email')}}</span>
                                            @endif
                                        </li>
                                        <li class="clearfix"></li>
                                        <li id="passwordf" class="">
                                            <label class="control-label" for="passwordf">Your Password <span class="req">*</span></label>
                                            <input value="" name="registration[password]" id="password" class="form-control password" type="password">
                                            @if($errors->has('registration.password'))
                                                <span class="help-block danger">{{$errors->first('registration.password')}}</span>
                                            @endif
                                        </li>
                                        <li class="clearfix"></li>
                                        <li id="password" class="">
                                            <label class="control-label" for="password">Confirm Password <span class="req">*</span></label>
                                            <input value="" name="registration[password_confirmation]]" id="password" class="form-control password" type="password">
                                        </li>
                                        <li class="clearfix"></li>
                                        <li class="unpadding-top action-last">
                                            {!! BsForm::checkbox('subscribe', 'I am happy to receive newsletters.', 1, true) !!}
                                        </li>
                                        <li class="clearfix"></li>
                                        <li class="unpadding-top action-last">
                                            <button class="btn" type="submit">Create an Account</button>
                                        </li>
                                    </ul>
                                {!! BsForm::close() !!}
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('script')

@endpush