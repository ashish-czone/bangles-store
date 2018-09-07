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
                                                    @component('blog::blog.elements.date', ['post' => $post, 'class' => 'date'])
                                                    @endcomponent
                                                    <h4 class="blog-title">{{$post->title}}</h4>
                                                    <div>
                                                        <ul class="list-inline">
                                                            <li>Category: </li>
                                                            @foreach($post->categories as $category)
                                                                <li><a href="{{route('blog.index')}}?filters[categories][title]={{$category->title}}">{{$category->title}}</a></li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                </div>


                                                    <div class="blogs-image">
                                                        @if($post->featured)
                                                        <ul class="list-inline">
                                                            <li><a href="{{ route('blog.view', ['post' => $post->slug])}}"><img src="{{$post->featured->file_thumbnails['LARGE']}}" alt="{{$post->title}}"></a></li>
                                                        </ul>
                                                        @endif
                                                    </div>


                                                <div class="intro">
                                                    {!! \Czone\Core\Api\Utils::convertHashTagsToLinks($post->description) !!}
                                                </div>
                                                <footer class="article-extras clearfix">
                                                    <ul class="post list-inline">
                                                        <li class="author"><span>Posted by -</span> {{$post->author->name}}</li>
                                                        <li>/</li>
                                                        <li class="comment">
                                                            <a href="#comments">
                                                                <span>{{$post->comments->count()}}</span> Comment </a>
                                                        </li>

                                                        <li class="post-action hidden-xs">
                                                            @if($post->previousPost)
                                                            <a class="btn btn-prev br" href="{{ route('blog.view', ['post' => $post->previousPost->slug])}}" title="Previous Article"><i class="fa fa-chevron-left"></i></a>
                                                            @endif
                                                            @if($post->nextPost)
                                                            <a class="btn btn-next" href="{{ route('blog.view', ['post' => $post->nextPost->slug])}}" title="Next Article"><i class="fa fa-chevron-right"></i></a>
                                                             @endif
                                                        </li>
                                                    </ul>

                                                    <ul class="post list-inline">
                                                        <li>Tags: </li>
                                                        @foreach($post->post_tags as $tag)
                                                            <li><a href="{{route('blog.index')}}?filters[post_tags][title]={{$tag->title}}"><span>{{$tag->title}}</span></a></li>
                                                        @endforeach
                                                    </ul>
                                                </footer>
                                                <div id="comment-form">
                                                    @if(config('comments.allow'))

                                                        @if(!config('comments.allow_registered_only') || (config('comments.allow_registered_only') && Auth::check('customers')))

                                                            @component('blog::blog.elements.comment_form', ['commentableId' => $post->id, 'commentableType' => $post->getTable() ,'id' => 'comment-form-abc', 'title' => 'Leave a comment'])
                                                            @endcomponent


                                                        @else
                                                            You must be <a href="{{route('customers.login')}}">logged</a> in to post a comment.
                                                        @endif
                                                    @endif
                                                </div>

                                            </div>
                                        </div>
                                    </article>
                                </div>
                                <div id="comments-area">
                                    <comments-list :auth="{{Auth::check('customers')?'true':'false'}}" :allow-comments-registered-only="{{config('comments.allow_registered_only')?'true':'false'}}" :allow-comments="{{config('comments.allow')?'true':'false'}}" :comments-list='{{$post->comments}}'></comments-list>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>

    Vue.component('comment-replies', {
        props: ['inititems'],
        data: function () {
            return {
                items: this.inititems
            }
        },

        template: `
        <div>
            <div v-for="item in items">
            Index:@{{item.comment}}
                </div>
            </div>
            `
    })

    Vue.component('comments-list', {
        props: {
            auth: Boolean,
            allowCommentsRegisteredOnly: Boolean,
            allowComments: Boolean,
            commentsList: Array
        },
        data: function () {
            return {
                list: this.commentsList
            }
        },
        methods:{
            toggleCommentForm: function (id) {
                 $('#comment-form-'+id).toggleClass('hidden')
            }
        },
        template: ` <div id="comments" class="comments">
                                    <h6 class="title-comment">Comments (@{{list.length}})</h6>
                                    <div class="row" v-for="comment in list">
                                        <div class="comment-head clearfix">
                                            <div class="post">
                                                <span class="author">Posted by <span class="bold">@{{comment.author?comment.author.name:comment.name}}</span></span>
                                                <span class="date">on @{{comment.created_at}}</span>
                                            </div>
                                            <div class="post-reply">
                                                <button class="btn enable" @click="toggleCommentForm(comment.id)" title="Add your thoughts">Reply</button>
                                                <div>
                                                    <form :id="'comment-form-'+comment.id" class="hidden">
                                                    <ul class="contact-form row list-unstyled">

                <li v-if="auth" class="col-md-24">
                    <label :for="'comment_author-'+comment.id" class="control-label">Your name <span class="req">*</span></label>
                                                                        <input :id="'comment_author-'+comment.id" name="name" class="form-control" type="text" required>
                                                                    </li>
                                                                    <li v-if="auth" class="clearfix"></li>

                                                                    <li v-if="auth" class="col-md-24">
                                                                        <label :for="'comment_email-'+comment.id" class="control-label">Your email <span class="req">*</span></label>
                                                                        <input :id="'comment_email-'+comment.id" name="email" class="form-control" type="email" required>
                                                                    </li>
                                                                    <li v-if="auth" class="clearfix"></li>


                <li class="col-md-24">
                    <label :for="'comment_body-'+comment.id" class="control-label">Your reply <span class="req">*</span></label>
                                                                    <textarea :id="'comment_body-'+comment.id" name="comment" cols="40" rows="5" class="form-control" required></textarea>
                                                                </li>
                                                                <li class="clearfix"></li>

                                                                <li class="col-md-24 unpadding-top unpadding-bottom">
                                                                    <button type="submit" :id="'comment-submit-'+comment.id" class="btn btn-1 unmargin">Post Reply</button>
                                                                </li>
                                                            </ul>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="comment-content">
                                            @{{comment.comment}}

                <comment-replies :inititems="comment.replies"></comment-replies>
                                        </div>
                                    </div>
                                </div>`
    })


    var vm = new Vue({
        el: "#comments-area",
        data:{}
    });


</script>
@endpush