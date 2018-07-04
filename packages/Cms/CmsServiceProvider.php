<?php

namespace Czone\Cms;

use Czone\Cms\Models\Content;
use Czone\Cms\Models\ContentType;
use Czone\Cms\Models\Page;
use Czone\Cms\Policies\ContentPolicy;
use Czone\Cms\Policies\ContentTypePolicy;
use Czone\Cms\Policies\PagePolicy;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\Theme\Menus\Menus;
use Illuminate\Database\Eloquent\Relations\Relation;

class CmsServiceProvider extends \Illuminate\Support\ServiceProvider
{

    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__ . '/views', 'cms');
        $this->loadMigrationsFrom(__DIR__.'/migrations');

	    \Gate::policy(Page::class, PagePolicy::class);
	    \Gate::policy(ContentType::class, ContentTypePolicy::class);
	    \Gate::policy(Content::class, ContentPolicy::class);

	    Relation::morphMap([
	    	Content::class
	    ]);

	    Menus::addMenuSegment(5, 'cms::pages.menu');
	    Permissions::register('pages', CmsConstants::getPermissions());

	    Permissions::register('Files', [CmsConstants::PERM_FILES_EDIT => 'Files Edit']);

	    $this->app->booted(function (){
		    \Route::group(['middleware' => 'web'], function (){
			    \Route::get('/{page}', ['as' => 'page.view', 'uses' => \Czone\Cms\Controllers\PagesController::class.'@display']);
		    });
	    });
    }

    public function register()
    {

    }
}