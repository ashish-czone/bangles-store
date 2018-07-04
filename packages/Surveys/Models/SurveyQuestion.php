<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 16/04/18
 * Time: 4:44 PM
 */

namespace Czone\Surveys\Models;


use Czone\Core\Position\Traits\PositionTrait;
use Czone\Questionnaire\Models\Question;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurveyQuestion extends \Eloquent
{

	use PositionTrait;

    protected $table = 'survey_questions';

	public $positionGroup = ['survey_category_id'];

	protected $adminFillable = ['survey_category_id', 'question_id', 'position'];

	protected $rules = [
		'question_id'           =>  'required|integer'
	];

	protected $fillable = ['position'];

	protected $casts = [
		'survey_category_id'    =>  'integer',
		'question_id'           =>  'integer',
		'position'              =>  'integer'
	];

    public static function boot(){
        parent::boot();
        static::deleted(function (SurveyQuestion $surveyQuestion){
            $surveyQuestion->surveyAttemptAnswer->delete();
        });
    }

    public function surveyCategory(){
        return $this->belongsTo(SurveyCategory::class);
    }

    public function question(){
        return $this->belongsTo(Question::class);
    }

    public function surveyAttemptAnswer(){
        return $this->hasOne(SurveyAttemptAnswer::class);
    }
}