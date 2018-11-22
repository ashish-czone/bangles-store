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
                                            <div class="article-content single-article-content col-md-24">
                                                <div class="clearfix" style="margin-bottom: 15px">
                                                    @component('blog::blog.elements.date', ['post' => $post, 'class' => 'date'])
                                                    @endcomponent
                                                    <h4 class="blog-title">{{$post->title}}</h4>

                                                </div>

                                                {{--@if($post->featured)--}}
                                                    {{--<div class="blogs-image">--}}

                                                        {{--<ul class="list-inline">--}}
                                                            {{--<li><a href="{{ route('blog.view', ['post' => $post->slug])}}"><img src="{{$post->featured->file_thumbnails['LARGE']}}" alt="{{$post->title}}"></a></li>--}}
                                                        {{--</ul>--}}

                                                    {{--</div>--}}

                                                {{--@endif--}}
                                                <div class="intro">
                                                    {!! \Czone\Core\Api\Utils::convertHashTagsToLinks($post->description) !!}
                                                </div>
                                                <footer class="article-extras clearfix">
                                                    <ul class="post">
                                                        <li>
                                                            <ul class="post-meta list-inline">
                                                                <li class="author"><span>Posted by-</span> {{$post->author->name}}</li>

                                                                <li>/</li>
                                                                <li class="comment">
                                                                    <a href="{{ route('blog.view', ['post' => $post->slug])}}#comments">
                                                                        <span>{{$post->comments_count}} {{$post->comments_count==1?'Comment':'Comments'}}</span></a>
                                                                </li>
                                                            </ul>
                                                            <ul class="post-meta list-inline">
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


                                                        <li class="post-action hidden-xs">
                                                            @if($post->previousPost)
                                                                <a class="btn btn-prev br" href="{{ route('blog.view', ['post' => $post->previousPost->slug])}}" title="Previous Article"><i class="fa fa-chevron-left"></i></a>
                                                            @endif
                                                            @if($post->nextPost)
                                                                <a class="btn btn-next" href="{{ route('blog.view', ['post' => $post->nextPost->slug])}}" title="Next Article"><i class="fa fa-chevron-right"></i></a>
                                                            @endif
                                                        </li>
                                                    </ul>

                                                </footer>
                                                <div id="comment-form">
                                                    @if(config('comments.allow'))

                                                        @if(!config('comments.allow_registered_only') || (config('comments.allow_registered_only') && Auth::check('customers')))

                                                            @component('blog::blog.elements.comment_form', ['url' => Auth::guard('admin')->check()?url('/admin/comments/comments/save'):route('comments.add'), 'commentableId' => $post->id, 'commentableType' => $post->getTable() ,'id' => 'comment-form-abc', 'title' => 'Leave a comment'])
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
                                    <div id="comments" class="comments">
                                        <h6 class="title-comment">Comments ({{$post->comments_count}})</h6>
                                    @foreach($post->comments as $comment)
                                    <comments-list commentable-type="{{$comment->getTable()}}" :commentable-id="{{$comment->id}}" :auth="{{Auth::guard()->check()?'true':'false'}}" :allow-comments-registered-only="{{config('comments.allow_registered_only')?'true':'false'}}" :allow-comments="{{config('comments.allow')?'true':'false'}}" :comment-data='{{$comment}}' post-route="{{Auth::guard('admin')->check()?url('/admin/comments/comments/save'):route('comments.add')}}"></comments-list>
                                    @endforeach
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

            <div class="row comment-reply" v-for="item in items">
                <div class="comment-head clearfix">
                    <div class="post">
                        <span class="author">Posted by <span class="bold"> @{{item.author?item.author.name:item.name}}</span></span>
                        <span class="date">on @{{ item.postedAt }}</span>
                    </div>
                </div>
                <div class="comment-content">
                        <p class="comment-comment">@{{item.comment}}</p>
                </div>
		    </div>
		</div>
        `
    })

    Vue.component('comments-list', {
        props: {
            auth: Boolean,
            allowCommentsRegisteredOnly: Boolean,
            allowComments: Boolean,
            commentData: Object,
            postRoute: String,
            commentableId: Number,
            commentableType: String,
        },
        data: function () {
            return {
                comment: this.commentData,
                name: '',
                email: '',
                commentText: ''
            }
        },
        methods:{
            toggleReplyForm: function (id) {
                 $('#comment-form-'+id).toggleClass('hidden')
            },
            postReply: function (id) {
                var _this = this
               let data = {
                            commentable_id: this.commentableId,
                            commentable_type: this.commentableType,
                            comment: this.commentText
                       }
                if(this.name)
                {
                    data.name = this.name
                }

                if(this.email)
                {
                    data.email = this.email
                }

                $.post(this.postRoute, data, function(resp){
                    var msg = ''
                    if(resp.publish_status=='{{\Czone\Comments\Models\Comment::PUBLISH_STATUS_PUBLISHED}}')
                    {
                        _this.comment.replies.push(resp)
                        msg = 'Reply has posted successfully';
                    }else{
                        msg = 'Your reply has been sent to admin for approval';
                    }
                    toastr.success(msg);

                    _this.commentText = ''
                    $('#comment-form-'+id).toggleClass('hidden')

                }).fail(function(err){
                    if(err.status==422)
                    {
                        data = JSON.parse(err.responseText)
                        for(i in data.errors)
                        {
                            toastr.error(data.errors[i][0])
                        }

                    }else{
                        toastr.error('An error occurred, please try later');
                    }
                })
            }
        },
        template: `
                                    <div class="row comment">
                                        <div class="comment-head clearfix">
                                            <div class="post">
                                                <span class="author">Posted by <span class="bold">@{{comment.author?comment.author.name:comment.name}}</span></span>
                                                <span class="date">on @{{comment.postedAt}}</span>
                                            </div>
                                            <div class="comment-content">
                                            <p class="comment-comment">
                                            @{{comment.comment}}
</p>
                                            <div class="comment-actions">
                                            <div class="replies-count"><i class="fa fa-reply"></i> @{{ comment.replies.length }}</div>
                                            <div class="post-reply">
                                                <div v-if="allowComments" class="">
                                                <div v-if="!allowCommentsRegisteredOnly || (allowCommentsRegisteredOnly && auth)">
                                                   <button class="btn enable" @click="toggleReplyForm(comment.id)" title="Add your thoughts">Reply</button>
                                                </div>
                                                </div>
                                                </div>

                                        </div>
                                            <form @submit.prevent="postReply(comment.id)" :id="'comment-form-'+comment.id" class="comment-reply-form hidden">
                                                    <ul class="contact-form row list-unstyled">

                <li v-if="!auth" class="col-md-24">
                    <label :for="'comment_author-'+comment.id" class="control-label">Your name <span class="req">*</span></label>
                                                                        <input :id="'comment_author-'+comment.id" name="name" v-model="name" class="form-control" type="text" required>
                                                                    </li>
                                                                    <li v-if="!auth" class="clearfix"></li>

                                                                    <li v-if="!auth" class="col-md-24">
                                                                        <label :for="'comment_email-'+comment.id" class="control-label">Your email <span class="req">*</span></label>
                                                                        <input :id="'comment_email-'+comment.id" name="email" v-model="email" class="form-control" type="email" required>
                                                                    </li>
                                                                    <li v-if="!auth" class="clearfix"></li>


                <li class="col-md-24">
                    <label :for="'comment_body-'+comment.id" class="control-label">Your reply <span class="req">*</span></label>
                                                                    <textarea :id="'comment_body-'+comment.id" name="comment" v-model="commentText" cols="40" rows="5" class="form-control" required></textarea>
                                                                </li>
                                                                <li class="clearfix"></li>

                                                                <li class="col-md-24 unpadding-top unpadding-bottom">
                                                                    <button type="submit" :id="'comment-submit-'+comment.id" class="btn btn-1 unmargin">Post Reply</button>
                                                                </li>
                                                            </ul>
                                                    </form>


                                        </div>
</div>
                                           <comment-replies :inititems="comment.replies"></comment-replies>
                                    </div>
                                `
    })


    var vm = new Vue({
        el: "#comments-area",
        data:{}
    });

//# sourceURL=singlePost.js
</script>
@endpush