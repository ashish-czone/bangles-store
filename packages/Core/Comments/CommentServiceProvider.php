<?php

    namespace Czone\Core\Comments;

    use Czone\Core\Comments\Models\Comment;
    use Czone\Core\Comments\Policies\CommentPolicy;
    use Illuminate\Support\ServiceProvider;

    class CommentServiceProvider extends ServiceProvider
    {
        public function boot()
        {
            \Gate::policy(Comment::class, CommentPolicy::class);
	        $this->loadMigrationsFrom(__DIR__.'/migrations');
        }

        public function register()
        {

        }
    }