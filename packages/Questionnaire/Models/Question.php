<?php

namespace Czone\Questionnaire\Models;

use Czone\Surveys\Models\SurveyQuestion;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends \Eloquent
{

	public $displayField = 'description';

	public static $fulltextColumns = ['description'];

	protected $fillable = ['description', 'category_id'];

	protected $rules = [
		'description'   =>  'required'
	];

    public static function boot(){
        parent::boot();
        static::deleted(function (Question $question){
            $question->questionAnswers->each->delete();
            $question->surveyQuestions->each->delete();
        });
    }

    public function questionAnswers(){
        return $this->hasMany(QuestionAnswer::class);
    }

    public function category(){
        return $this->belongsTo(config('questionnaire.categoryClass'), 'category_id');
    }

    public function surveyQuestions(){
        return $this->hasMany(SurveyQuestion::class);
    }

}