<?php

namespace Czone\Surveys;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Surveys\Models\Survey;
use Czone\Surveys\Models\SurveyAttempt;
use Czone\Surveys\Models\SurveyAttemptAnswer;
use Czone\Surveys\Models\SurveyCategory;
use Czone\Surveys\Models\SurveyQuestion;
use Czone\Surveys\Policies\SurveyAttemptPolicy;
use Czone\Surveys\Policies\SurveyCategoryPolicy;
use Czone\Surveys\Policies\SurveyPolicy;
use Czone\Theme\Menus\Menus;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class SurveysServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {

        Relation::morphMap([
            Survey::class,
            SurveyAttempt::class,
            SurveyCategory::class,
            SurveyAttemptAnswer::class
        ]);

        if($this->app->request->segment(1) === 'admin'){
            \Gate::policy(Survey::class, SurveyPolicy::class);
            \Gate::policy(SurveyAttempt::class, SurveyAttemptPolicy::class);
            \Gate::policy(SurveyCategory::class, SurveyCategoryPolicy::class);
        }


        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__.'/views', 'surveys');
        $this->loadMigrationsFrom(__DIR__.'/migrations');

	    Menus::addMenuSegment(7, 'surveys::surveys.menu');

	    Permissions::register('surveys',  SurveysConstants::getPermissions());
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