<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 16/04/18
 * Time: 4:28 PM
 */

namespace Czone\Surveys\Models;


use Czone\Core\Position\Traits\PositionTrait;
use Illuminate\Database\Eloquent\SoftDeletes;

class SurveyCategory extends \Eloquent
{

	use PositionTrait;

    protected $table = 'survey_categories';

	public $positionGroup = ['survey_id'];



	protected $rules    =   [
		'category_id'   =>  'required|integer',
		'survey_id'     =>  'required|integer',
	];

	protected $casts = [
		'survey_id' =>  'integer',
		'category_id'=> 'integer',
		'position'  =>  'integer'
	];

	protected $fillable = ['position', 'survey_id', 'category_id'];

	public static function boot()
	{
		parent::boot();

		static::deleted(function(SurveyCategory $surveyCategory){
            $surveyCategory->surveyQuestions->each->delete();
		});
	}

    public function survey(){
        return $this->belongsTo(Survey::class);
    }

    public function category(){
        return $this->belongsTo(config('surveys.categoryClass'), 'category_id');
    }

    public function surveyQuestions(){
        return $this->hasMany(SurveyQuestion::class);
    }
}