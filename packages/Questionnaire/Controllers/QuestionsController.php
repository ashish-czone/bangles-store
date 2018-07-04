<?php

namespace Czone\Questionnaire\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Questionnaire\Models\Question;
use Czone\Questionnaire\Models\QuestionAnswer;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class QuestionsController extends Controller
{
    use CrudControllerTrait;

	public function updatePosition($answerId)
	{
		$answer = QuestionAnswer::findOrFail($answerId);
		$answer->position = \Request::input('index');
		$answer->save();

		return $answer;
	}

	public function filterQuestions()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->get();

		return $results;
	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		$query = $modelClass
			::applyFilters(\Request::input('filters', []))
			->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'));

			 if(\Request::input('keyword')){
				 $query->whereMatch(
					 Question::$fulltextColumns,
					 \Request::input('keyword'),
					 'ALL_WORDS'
				 );
			 }

		$results = $query->paginate();

		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', ['schema' => [], 'data' => $results]);
		}

	}

	protected function save()
	{
		/**
		 * @var $model \Eloquent
		 */
		$modelClass = self::getModelClass();
		$model = app($modelClass);
		$model->fill(\Request::all());
		$request = app(Request::class);
		$rules = $model->getValidationRules(['questionAnswers']);
		$this->validate($request, $rules);
		$request = \Request::all();

		if(isset($request['questionAnswers']))
		{
			$position = 0;
			foreach ($request['questionAnswers'] as $key => $category){
				$position++;
				$request['questionAnswers'][$key]['position'] = $position;
			}
		}

		$model = app($modelClass)->saveRelated($request, ['questionAnswers']);

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::with(['questionAnswers'=>function($query){
						$query->orderBy('position');
					}])->findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model]);
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$this->validate(app(Request::class), $model->getValidationRules(['questionAnswers']));

		$request = \Request::all();

		if(isset($request['questionAnswers']))
		{
			$position = 0;
			foreach ($request['questionAnswers'] as $key => $category){
				$position++;
				$request['questionAnswers'][$key]['position'] = $position;
			}
		}

		$model = $model->saveRelated($request, ['questionAnswers']);
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}
	}
}