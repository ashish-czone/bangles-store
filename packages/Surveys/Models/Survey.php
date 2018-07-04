<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/04/18
 * Time: 3:56 PM
 */

namespace Czone\Surveys\Models;


use Czone\Surveys\Traits\SurveyCategoryTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class Survey extends \Eloquent
{

	protected $rules = [
		'title' =>  'required|max:255',
	];

	protected $casts    =   [
		'survey_id' =>  'integer'
	];

	public static function boot(){
	    parent::boot();
	    static::deleted(function (Survey $survey){
	        $survey->surveyCategories->each->delete();
        });
    }

    public function categories(){
        return $this->belongsToMany(config('surveys.categoryClass'), 'surveys_categories_ref', 'survey_id', 'category_id');
    }

    public function surveyCategories(){
        return $this->hasMany(SurveyCategory::class);
    }


}