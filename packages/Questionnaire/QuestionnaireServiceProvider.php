<?php

namespace Czone\Questionnaire;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Questionnaire\Models\Question;
use Czone\Questionnaire\Policies\QuestionPolicy;
use Czone\Theme\Menus\Menus;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class QuestionnaireServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        \Gate::policy(Question::class, QuestionPolicy::class);

        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'questionnaire');
        $this->loadMigrationsFrom(__DIR__.'/migrations');

	    Menus::addMenuSegment(7, 'questionnaire::questions.menu');

	    Permissions::register('questions',  QuestionnaireConstants::getPermissions());

    }


    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

    }

}