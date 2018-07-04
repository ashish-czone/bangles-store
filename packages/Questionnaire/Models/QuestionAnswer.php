<?php

namespace Czone\Questionnaire\Models;

use Czone\Core\Position\Traits\PositionTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class QuestionAnswer extends \Eloquent
{
	use PositionTrait;

	public $attributes = [
		'score' =>  0
	];

	protected $casts    =   [
		'question_id'   =>  'integer',
		'score' => 'double'
	];

	protected $rules = [
        'description'   =>  'required',
        'score'         =>  'required'
	];


    public function question(){
        return $this->belongsTo(Question::class);
    }

}