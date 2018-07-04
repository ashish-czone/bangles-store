<?php

namespace Czone\Surveys\Traits;

use Czone\Surveys\Models\Survey;

trait SurveyCategoryTrait
{

    public function surveys(){
        return $this->belongsToMany(Survey::class, 'surveys_categories_ref', 'category_id', 'survey_id');
    }

}