@extends('layouts.app', ['bodyClasses' => 'templatePage notouch'])
@section('title')
    Thank-You
@endsection
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">

                {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                        [
                            'title' =>  'Home',
                            'href'  =>  route('home'),
                            'link'  =>  true
                        ]

                ]) !!}

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header">
                                <h1 id="page-title">Thank You For Contacting Us</h1>
                            </div>
                            <div id="col-main" class="col-md-24 normal-page clearfix">
                                <div class="page about-us ">
                                        Our team will contact you soon.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection