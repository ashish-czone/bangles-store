@extends('layouts.app', ['bodyClasses' => 'templateBlog notouch'])
@section('title')
    Blog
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
                           'title' => 'Blog',
                           'href'  =>  '#'
                       ]
               ]) !!}
                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header" class="col-md-24">
                                <h1 id="page-title">{{config('app.name')}} Blogs</h1>
                            </div>
                            <div id="col-main" class="blog blog-page col-xs-24 col-sm-18 col-content col-content ">
                                <div class="blog-content-wrapper">
                                    @if($posts)
                                        @foreach($posts as $key => $post)
                                        <div class="blogs post-{{$post->getKey()}} @if($key+1 == $posts->count()) last @endif clearfix">
                                            <article class="blogs-item">
                                                <div class="row">
                                                    <div class="article-content col-md-24">
                                                        <div class="article-content-inner">
                                                            <div>
                                                                @component('Blog::blog.elements.date', ['post' => $post])
                                                                @endcomponent
                                                                <h4><a href="{{ route('blog.view', ['post' => $post->slug])}}">{{$post->title}}</a></h4>
                                                            </div>

                                                            <div class="blogs-image">
                                                                @if($post->featured)
                                                                    <ul class="list-inline">
                                                                        <li><a href="{{ route('blog.view', ['post' => $post->slug])}}"><img src="{{$post->featured->file}}" alt="{{$post->featured->alt}}"></a></li>
                                                                    </ul>
                                                                @endif
                                                            </div>

                                                            <div class="intro">
                                                                {!! $post->description !!}
                                                            </div>
                                                            <ul class="post list-inline">
                                                                <li class="author">{{$post->author->name}}</li>
                                                                <li>/</li>
                                                                <li class="comment">
                                                                    <a href="#">
                                                                        <span>{{$post->comments_count}}</span> Comment </a>
                                                                </li>
                                                                <li class="post-action">
                                                                    <a class="btn btn-1 enable hidden-xs" href="{{ route('blog.view', ['post' => $post->slug])}}" title="Add your thoughts">Post Comment</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                        @endforeach
                                    @else
                                        <div class="blogs clearfix">No posts found</div>
                                    @endif


                                </div>
                                {{--pagination--}}
                                @if($posts->hasPages())
                                    <div class="pagination clearfix">
                                        <ul class="list-inline">
                                            <li class="prev"><a class="disabled" href="{{$posts->previousPageUrl()}}"><i class="fa fa-angle-double-left"></i>Previous</a></li>
                                            <li class="next"><a href="{{$posts->nextPageUrl()}}">Next<i class="fa fa-angle-double-right"></i></a></li>
                                        </ul>
                                        <p class="pagination-num-showing hidden-xs">
                                            Showing {{$posts->currentPage()}} of {{$posts->total()}} total
                                        </p>
                                    </div>
                                @endif

                                {{--pagination--}}
                            </div>
                            {{-- RIGHT SIDEBAR --}}
                            <div class="col-xs-24 col-sm-6 sidebar right-slidebar">
                                <div class="group_sidebar">
                                    <div class="sb-wrapper">
                                        <h6 class="sb-title"><i class="fa fa-pencil-square-o"></i> Recent Articles</h6>
                                        <div class="blogs sb-content">
                                            <div class="blogs-item">
                                                <h4><a href="./article-left.html">sample blog post with left...</a></h4>
                                                <ul class="post list-inline">
                                                    <li class="author">Jin Alkaid</li>
                                                    <li>/</li>
                                                    <li class="comment">
                                                        <a href="#">
                                                            <span>10</span> Comments </a>
                                                    </li>
                                                </ul>
                                                <div class="intro">
                                                    Shoe street style leather tote oversized sweatshirt A.P.C. Prada Saffiano crop slipper denim shorts spearmint. Braid skirt round sunglasses seam...
                                                </div>
                                            </div>
                                            <div class="blogs-item">
                                                <h4><a href="./article.html">vel illum qui dolorem eum...</a></h4>
                                                <ul class="post list-inline">
                                                    <li class="author">Jin Alkaid</li>
                                                    <li>/</li>
                                                    <li class="comment">
                                                        <a href="#">
                                                            <span>7</span> Comment </a>
                                                    </li>
                                                </ul>
                                                <div class="intro">
                                                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab...
                                                </div>
                                            </div>
                                            <div class="blogs-item">
                                                <h4><a href="./article.html">sample blog post full width...</a></h4>
                                                <ul class="post list-inline">
                                                    <li class="author">Jin Alkaid</li>
                                                    <li>/</li>
                                                    <li class="comment">
                                                        <a href="#">
                                                            <span>5</span> Comments </a>
                                                    </li>
                                                </ul>
                                                <div class="intro">
                                                    Shoe street style leather tote oversized sweatshirt A.P.C. Prada Saffiano crop slipper denim shorts spearmint. Braid skirt round sunglasses seam...
                                                </div>
                                            </div>
                                            <div class="blogs-item">
                                                <h4><a href="./article.html">Respond transformative practices</a></h4>
                                                <ul class="post list-inline">
                                                    <li class="author">Jin Alkaid</li>
                                                    <li>/</li>
                                                    <li class="comment">
                                                        <a href="#">
                                                            <span>3</span> Comments </a>
                                                    </li>
                                                </ul>
                                                <div class="intro">
                                                    Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab...
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        {{-- RIGHT SIDEBAR --}}
                            <!-- End of layout -->
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection