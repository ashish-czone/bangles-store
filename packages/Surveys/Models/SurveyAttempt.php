<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 17/04/18
 * Time: 11:36 AM
 */

namespace Czone\Surveys\Models;


use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Media\Traits\HasMediaAttributes;

class SurveyAttempt extends \Eloquent
{
	use HasMedia;

    const STATUS_ASSIGNED = 'assigned';
    const STATUS_ATTEMPTED = 'attempted';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_EXPIRED = 'expired';

	protected $rules = [
		'survey_date'   =>  'required|date',
		'evaluator_id'  =>  'required|integer',
		'evaluator_type'=>  'required',
		'surveyable_id' =>  'required|integer',
		'surveyable_type' => 'required'
	];


	protected $adminFillable = ['evaluator_id', 'evaluator_type', 'survey_date', 'surveyable_id', 'surveyable_type', 'survey_id', 'notes', 'submitted_at'];

	protected $fillable =   ['survey_date', 'survey_id', 'notes', 'submitted_at'];

    public static function boot(){
        parent::boot();
        static::deleted(function (SurveyAttempt $surveyAttempt){
            $surveyAttempt->surveyAttemptAnswers->each->delete();
        });
    }

    public function getStatusOptions(){
        return [
            static::STATUS_ASSIGNED => 'assigned',
            static::STATUS_ATTEMPTED => 'attempted',
            static::STATUS_ACCEPTED => 'accepted',
            static::STATUS_REJECTED => 'rejected',
	        static::STATUS_EXPIRED => 'expired'
        ];
    }

    public function surveyAttemptAnswers(){
        return $this->hasMany(SurveyAttemptAnswer::class);
    }

    public function evaluator(){
        return $this->morphTo();
    }

    public function surveyable(){
        return $this->morphTo();
    }

    public function survey(){
        return $this->belongsTo(Survey::class);
    }

    public function scopeAggregated(\Illuminate\Database\Eloquent\Builder $builder){
        return $builder
            ->join('survey_attempt_answers', 'survey_attempts.id', '=', 'survey_attempt_id')
            ->join('question_answers', 'question_answers.id', '=', 'question_answer_id')
            ->join('survey_questions', 'survey_questions.id', '=', 'survey_question_id')
            ->join('survey_categories', 'survey_categories.id', '=', 'survey_category_id')
            ->where('survey_attempts.status', SurveyAttempt::STATUS_ACCEPTED)
            ;
    }

    public function createSnapshot(){


        foreach ($this->surveyAttemptAnswers as $surveyAttemptAnswer){
            if($surveyAttemptAnswer->surveySubmission){
                $surveyAttemptAnswer->surveySubmission->delete();
            }


            $surveySubmission = app(SurveySubmission::class);
            //If no answer was selected for a question, continue
            if(!$surveyAttemptAnswer->questionAnswer){
                continue;
            }
            //If valid relations do not exist, lets continue
            if(!$surveyAttemptAnswer->surveyQuestion || !$surveyAttemptAnswer->surveyQuestion->surveyCategory || !$surveyAttemptAnswer->surveyQuestion->surveyCategory->category || !$surveyAttemptAnswer->surveyQuestion->question){
                continue;
            }
            $surveySubmission->survey_attempt_answer_id = $surveyAttemptAnswer->id;
            $surveySubmission->category = $surveyAttemptAnswer->surveyQuestion->surveyCategory->category->name;
            $surveySubmission->category_position = $surveyAttemptAnswer->surveyQuestion->surveyCategory->position;
            $surveySubmission->question = $surveyAttemptAnswer->surveyQuestion->question->description;
            $surveySubmission->question_position = $surveyAttemptAnswer->surveyQuestion->position;
            $surveySubmission->answer = $surveyAttemptAnswer->questionAnswer->description;
            $surveySubmission->score = $surveyAttemptAnswer->questionAnswer->score;
            $surveySubmission->save();
        }
    }

    public function gaugeChart(){
        return $this->medium()->where('type', 'gauge-chart');
    }
}