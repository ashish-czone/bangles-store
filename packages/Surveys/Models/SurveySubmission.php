<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 16/04/18
 * Time: 5:57 PM
 */

namespace Czone\Surveys\Models;


class SurveySubmission extends \Eloquent
{
    protected $casts = [
		'survey_attempt_id' =>  'integer',
		'score' =>  'float'
	];

    protected $fillable = ['survey_attempt_answer_id'];

    public function surveyAttemptAnswer(){
        return $this->belongsTo(SurveyAttemptAnswer::class);
    }
}