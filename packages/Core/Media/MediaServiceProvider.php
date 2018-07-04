<?php

namespace Czone\Core\Media;
use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Policies\MediaPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class MediaServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
    	$this->loadViewsFrom(__DIR__.'/views', 'media');

    	\Gate::policy(Media::class, MediaPolicy::class);

        Blueprint::macro('media', function ($prefix = 'file'){
            $this->string($prefix, 1000);
            if($prefix){$prefix = $prefix.'_';}
            $this->string($prefix.'metadata', 1000);
            $this->string($prefix.'size', 1000);
            $this->string($prefix.'thumbnails', 1000)->nullable();
        });

        Blueprint::macro('nullableMedia', function ($prefix = 'file'){
            $this->string($prefix, 1000)->nullable();
            if($prefix){$prefix = $prefix.'_';}
            $this->string($prefix.'metadata', 1000)->nullable();
            $this->string($prefix.'size', 1000)->nullable();
	        $this->string($prefix.'thumbnails', 1000)->nullable();
        });

        Blueprint::macro('dropMedia', function ($prefix = 'file'){
            $this->dropColumn($prefix);
            if($prefix){$prefix = $prefix.'_';}
            $this->dropColumn($prefix.'metadata');
            $this->dropColumn($prefix.'size');
            $this->dropColumn($prefix.'thumbnails');
        });

        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        Relation::morphMap([
            'media' =>  Media::class
        ]);
    }

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {

    }
}