@extends('layouts.app', ['bodyClasses' => 'templateBlog notouch', 'meta_title' => config('app.name').' - Blog', 'meta_description' => config('app.name').' - Blog', 'meta_keywords' => config('app.name').' - Blog'])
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
                                <h1 id="page-title">{{config('app.name')}} Blog</h1>
                            </div>
                            <div id="col-main" class="blog blog-page col-xs-24 col-sm-18 col-content col-content ">
                                <div class="blog-content-wrapper">
                                    @if($posts)
                                        @foreach($posts as $key => $post)
                                        <div class="blogs post-{{$post->getKey()}} @if($key+1 == $posts->count()) last @endif clearfix">
                                            <article class="blogs-item">
                                                <div class="row">
                                                    <div class="article-content col-md-24">
                                                        <div class="article-content-inner" style="display: flex">
                                                            <div>

                                                                <h4 class="post-title" style="padding-left: 0;margin-bottom: 0"><a href="{{ route('blog.view', ['post' => $post->slug])}}">{{$post->title}}</a></h4>
                                                                <div class="post-date" style="font-size: 90%;color: #666;margin-bottom: 10px">{{\Czone\Core\Api\Utils::formatDate($post->created_at)}}</div>
                                                                    <div class="intro">
                                                                        {!! $post->excerpt !!} <a class="readmore" href="{{ route('blog.view', ['post' => $post->slug])}}"><span>more&raquo;</span></a>
                                                                    </div>
                                                                    <ul class="post list-inline">
                                                                        <li>
                                                                            <ul class="list-inline">
                                                                                <li class="author"><span>Posted by-</span> {{$post->author->name}}</li>

                                                                                <li>/</li>
                                                                                <li class="comment">
                                                                                    <a href="{{ route('blog.view', ['post' => $post->slug])}}#comments">
                                                                                        <span>{{$post->comments_count}} {{$post->comments_count==1?'Comment':'Comments'}}</span></a>
                                                                                </li>
                                                                            </ul>
                                                                            <ul class="list-inline">
                                                                                @if(!$post->categories->isEmpty())
                                                                                    <li>
                                                                                        <span class="post-meta-title">Category-</span>
                                                                                        @foreach($post->categories as $category)

                                                                                            <a href="{{route('blog.index')}}?filters[categories][title]={{$category->title}}"><span>{{$category->title}}</span></a>

                                                                                        @endforeach
                                                                                    </li>
                                                                                @endif
                                                                                @if(!$post->categories->isEmpty() && !$post->post_tags->isEmpty())
                                                                                    <li>/</li>
                                                                                @endif
                                                                                @if(!$post->post_tags->isEmpty())
                                                                                    <li>
                                                                                        <span class="post-meta-title">Tags-</span>
                                                                                        @foreach($post->post_tags as $tag)
                                                                                            <a class="post-tag" href="{{route('blog.index')}}?filters[post_tags][title]={{$tag->title}}"><span>{{$tag->title}}</span></a>
                                                                                        @endforeach
                                                                                    </li>
                                                                                @endif


                                                                            </ul>
                                                                        </li>


                                                                        {{--@if(config('comments.allow'))
                                                                            <li class="post-action">
                                                                                <a class="btn btn-1 enable hidden-xs" href="{{ route('blog.view', ['post' => $post->slug])}}#comment-form" title="Add your thoughts">Post Comment</a>
                                                                            </li>
                                                                        @endif--}}
                                                                    </ul>

                                                            </div>




                                                                <div class="blogs-image" style="width: 200px;">
                                                                    @if($post->featured)
                                                                    <ul class="list-inline">
                                                                        <li><a href="{{ route('blog.view', ['post' => $post->slug])}}"><img src="{{$post->featured->file_thumbnails['SMALL']}}" alt="{{$post->featured->alt}}"></a></li>
                                                                    </ul>
                                                                    @endif
                                                                </div>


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
                            @component('blog::blog.elements.right_sidebar', [
                            'title' => 'Recent Articles',
                            'posts' => Czone\Blog\Models\Post::published()
                                            ->withCount(['comments' => function($query){
                                                $query->where('publish_status',  \Eloquent::PUBLISH_STATUS_PUBLISHED);
                                            }])
                                            ->orderBy('created_at', 'desc')
                                            ->limit(3)
                                            ->get()
					            ,
					         'categories' => Czone\Core\Categories\Models\Category::published()->where('type', 'posts')->get()
					            ])
                            @endcomponent
                        {{-- RIGHT SIDEBAR --}}
                            <!-- End of layout -->
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection