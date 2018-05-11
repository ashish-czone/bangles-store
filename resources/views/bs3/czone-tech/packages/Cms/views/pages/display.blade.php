@extends('layouts.app', ['bodyClasses' => 'templatePage notouch', 'meta_description' =>  $page->metafields_description])
@section('title')
    {{!empty($page->metafields_title)?$page->metafields_title:$page->title}}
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
                            'title' =>$page->title,
                            'href'  =>  '#'
                        ]
                ]) !!}

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header">
                                <h1 id="page-title">{{$page->title}}</h1>
                            </div>
                            <div id="col-main" class="col-md-24 normal-page clearfix">
                                <div class="page about-us ">
                                    {!! $page->description !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection