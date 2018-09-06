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
                                                                @component('blog::blog.elements.date', ['post' => $post, 'class' => 'date'])
                                                                @endcomponent
                                                                <h4><a href="{{ route('blog.view', ['post' => $post->slug])}}">{{$post->title}}</a></h4>
                                                               <div>
                                                                   <ul class="list-inline">
                                                                       <li>Category: </li>
                                                                       @foreach($post->categories as $category)
                                                                           <li>
                                                                               <a href="{{route('blog.index')}}?filters[categories][title]={{$category->title}}">{{$category->title}}</a>
                                                                           </li>
                                                                       @endforeach
                                                                   </ul>
                                                               </div>
                                                            </div>

                                                            <div class="blogs-image">
                                                                @if($post->featured)
                                                                    <ul class="list-inline">
                                                                        <li><a href="{{ route('blog.view', ['post' => $post->slug])}}"><img src="{{$post->featured->file_thumbnails['LARGE']}}" alt="{{$post->featured->alt}}"></a></li>
                                                                    </ul>
                                                                @endif
                                                            </div>

                                                            <div class="intro">
                                                                {!! $post->excerpt !!} <a class="readmore" href="{{ route('blog.view', ['post' => $post->slug])}}"><span>Read More</span></a>
                                                            </div>
                                                            <ul class="post list-inline">
                                                                <li class="author"><span>Posted by -</span> {{$post->author->name}}</li>

                                                                    <li>/</li>
                                                                    <li class="comment">
                                                                        <a href="{{ route('blog.view', ['post' => $post->slug])}}#comments">
                                                                            <span>{{$post->comments_count}}</span> Comment </a>
                                                                    </li>
                                                                @if(config('comments.allow'))
                                                                    <li class="post-action">
                                                                        <a class="btn btn-1 enable hidden-xs" href="{{ route('blog.view', ['post' => $post->slug])}}#comment-form" title="Add your thoughts">Post Comment</a>
                                                                    </li>
                                                                @endif
                                                            </ul>

                                                            <ul class="post list-inline">
                                                                <li>Tags: </li>
                                                                @foreach($post->post_tags as $tag)
                                                                    <li><a href="{{route('blog.index')}}?filters[post_tags][title]={{$tag->title}}"><span>{{$tag->title}}</span></a></li>
                                                                @endforeach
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
                            @component('blog::blog.elements.right_sidebar', [
                            'title' => 'Recent Articles',
                            'posts' => Czone\Blog\Models\Post::published()
                                            ->withCount(['comments' => function($query){
                                                $query->where('publish_status',  \Eloquent::PUBLISH_STATUS_PUBLISHED);
                                            }])
                                            ->orderBy('created_at', 'desc')
                                            ->limit(6)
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