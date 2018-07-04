<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 16/04/18
 * Time: 5:57 PM
 */

namespace Czone\Surveys\Models;


use Czone\Core\Media\Traits\HasMedia;
use Czone\Questionnaire\Models\QuestionAnswer;

class SurveyAttemptAnswer extends \Eloquent
{
    use HasMedia;

	protected $casts    =   [
		'survey_attempt_id' =>  'integer',
		'survey_question_id'=>  'integer',
		'question_answer_id'=>  'integer'
	];

    protected $fillable = ['survey_attempt_id', 'survey_question_id', 'question_answer_id', 'comment'];

	public static $inheritsPermissionsFrom = SurveyAttempt::class;

    public function surveyQuestion(){
        return $this->belongsTo(SurveyQuestion::class);
    }

    public function questionAnswer(){
        return $this->belongsTo(QuestionAnswer::class);
    }

    public function surveyAttempt(){
        return $this->belongsTo(SurveyAttempt::class);
    }

    public function surveySubmission(){
        return $this->hasOne(SurveySubmission::class);
    }
}