<?php

namespace Czone\Core\Tags;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Tags\Models\Tag;
use Czone\Core\Tags\Policies\TagPolicy;
use Illuminate\Support\ServiceProvider;

class TagsServiceProvider extends ServiceProvider
{

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->loadViewsFrom(__DIR__.'/views', 'tags');

	    \Gate::policy(Tag::class, TagPolicy::class);

	    Permissions::register('tags', TagsConstants::getPermissions());
    }

    public function register()
    {

    }
}