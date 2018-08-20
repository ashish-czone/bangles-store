@extends('layouts.app', ['bodyClasses' => 'templateBlog notouch'])
@section('title')
    Blogs
@endsection
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">
                {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                       [
                           'title' =>  'Blog',
                           'href'  =>  route('blog.index')
                       ],
                       [
                           'title' => $post->title,
                           'href'  =>  '#'
                       ]
               ]) !!}
                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="page-header" class="col-md-24">
                                <h1 id="page-title" class="large"></h1>
                            </div>
                            <div id="col-main" class="blog article-page col-xs-24 col-sm-24 ">
                                <div class="article">
                                    <article class="blogs-item">
                                        <div class="row">
                                            <div class="article-content col-md-24">
                                                <div>
                                                    @component('Blog::blog.elements.date', ['post' => $post])
                                                    @endcomponent
                                                    <h4 class="blog-title">{{$post->title}}</h4>
                                                </div>


                                                    <div class="blogs-image">
                                                        @if($post->featured)
                                                        <ul class="list-inline">
                                                            <li><a href="{{ route('blog.view', ['post' => $post->slug])}}"><img src="{{$post->featured->file}}" alt="{{$post->title}}"></a></li>
                                                        </ul>
                                                        @endif
                                                    </div>


                                                <div class="intro">
                                                    {!! $post->description !!}
                                                </div>
                                                <footer class="article-extras clearfix">
                                                    <ul class="post list-inline">
                                                        <li class="author">{{$post->author->name}}</li>
                                                        <li>/</li>
                                                        <li class="comment">
                                                            <a href="#comments">
                                                                <span>{{$post->comments->count()}}</span> Comment </a>
                                                        </li>
                                                        <li class="post-action hidden-xs">
                                                            <a class="btn btn-prev br" href="#" title="Previous Article"><i class="fa fa-chevron-left"></i></a>
                                                            <a class="btn btn-next" href="#" title="Next Article"><i class="fa fa-chevron-right"></i></a>
                                                        </li>
                                                    </ul>
                                                </footer>
                                                @if(config('comments.allow'))

                                                    @if(!config('comments.allow_registered_only') || (config('comments.allow_registered_only') && Auth::check('customers')))
                                                   {!! BsForm::open(['route' => 'comments.add']) !!}

                                                    {!! BsForm::hidden('commentable_id', $post->id) !!}
                                                    {!! BsForm::hidden('commentable_type', $post->getTable()) !!}

                                                    <div id="comment-form" class="comments">
                                                        <h6 class="general-title">Leave a comment</h6>
                                                        <ul class="contact-form row list-unstyled">
                                                            @if(!Auth::check('customers'))
                                                                <li class="col-md-24">
                                                                    <label for="comment_author" class="control-label">Your name <span class="req">*</span></label>
                                                                    <input id="comment_author" name="name" class="form-control" type="text">
                                                                </li>
                                                                <li class="clearfix"></li>

                                                                <li class="col-md-24">
                                                                    <label for="comment_email" class="control-label">Your email <span class="req">*</span></label>
                                                                    <input id="comment_email" name="email" class="form-control" type="text">
                                                                </li>
                                                                <li class="clearfix"></li>
                                                            @endif

                                                            <li class="col-md-24">
                                                                <label for="comment_body" class="control-label">Your comment <span class="req">*</span></label>
                                                                <textarea id="comment_body" name="comment" cols="40" rows="5" class="form-control"></textarea>
                                                            </li>
                                                            <li class="clearfix"></li>

                                                            <li class="col-md-24 unpadding-top unpadding-bottom">
                                                                <button type="submit" id="comment-submit" class="btn btn-1 unmargin">Post Comment</button>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    {!! BsForm::close() !!}
                                                    @else
                                                        You must be <a href="{{route('customers.login')}}">logged</a> in to post a comment.
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                </div>
                                <div id="comments" class="comments">
                                    @if($post->comments->count())
                                        <h6 class="title-comment">Comments ({{$post->comments->count()}})</h6>
                                        @foreach($post->comments as $comment)
                                        <div class="row">
                                        <div class="comment-head clearfix">
                                            <div class="post">
                                                <span class="author">Post by <span class="bold">{{$comment->author?$comment->author->name:$comment->name}}</span></span>
                                                <span class="date">on {{date('d M, Y', strtotime($comment->created_at))}}</span>
                                            </div>
                                            <div class="post-reply">
                                                <button class="btn enable" onclick="window.location='#'" title="Add your thoughts">Reply</button>
                                            </div>
                                        </div>
                                        <div class="comment-content">
                                           {!! $comment->comment !!}
                                        </div>
                                    </div>
                                        @endforeach
                                    @else
                                        <h6 class="title-comment">No Comments Yet</h6>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection