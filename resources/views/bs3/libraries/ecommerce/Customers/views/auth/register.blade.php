@extends('layouts.app', ['bodyClasses' => 'notouch'])
@section('title')
    {{'Register'}}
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
                           'title' => 'Create Account',
                           'href'  =>  '#'
                       ]
               ]) !!}

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header" class="col-md-24">
                                <h1 id="page-title">Register</h1>
                            </div>
                            <div id="col-main" class="col-md-24 register-page clearfix">
                                {!! \BsForm::open(['route' => 'customers.postRegister']) !!}
                                    <ul id="register-form" class="row list-unstyled">
                                        <li id="first_namef">
                                            <label class="control-label" for="first_name">Name <span class="req">*</span></label>
                                            <input name="name" id="first_name" class="form-control" type="text">
                                            @include('elements.form_element_error', ['attribute' => 'name'])
                                        </li>
                                        <li class="clearfix"></li>
                                        <li id="emailf" class="">
                                            <label class="control-label" for="email">Your Email <span class="req">*</span></label>
                                            <input name="registration[email]" id="email" class="form-control " type="email">
                                            @include('elements.form_element_error', ['attribute' => 'registration.email'])
                                        </li>
                                        <li class="clearfix"></li>
                                        <li id="passwordfc" class="">
                                            <label class="control-label" for="passwordf">Your Password <span class="req">*</span></label>
                                            <input value="" name="registration[password]" id="passwordf" class="form-control password" type="password">
                                            @include('elements.form_element_error', ['attribute' => 'registration.password'])
                                        </li>
                                        <li class="clearfix"></li>
                                        <li id="password" class="">
                                            <label class="control-label" for="password">Confirm Password <span class="req">*</span></label>
                                            <input value="" name="registration[password_confirmation]]" id="password" class="form-control password" type="password">
                                            @include('elements.form_element_error', ['attribute' => 'registration.password_confirmation'])
                                        </li>
                                        <li class="clearfix"></li>
                                        <li class="unpadding-top action-last">
                                            {!! BsForm::checkbox('subscribe', 'I am happy to receive newsletters.', 1, true) !!}
                                        </li>
                                        <li class="clearfix"></li>
                                        <li class="unpadding-top action-last">
                                            <button class="btn" type="submit">Create an Account</button>
                                        </li>
                                        <li>
                                            <a class="action" href="{{route('customers.login')}}">Return to login?</a>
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