<?php

namespace Czone\Surveys\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Questionnaire\Models\Question;
use Czone\Surveys\Models\SurveyAnswer;
use Czone\Surveys\Models\SurveyAttempt;
use Czone\Surveys\Models\SurveyAttemptAnswer;
use Czone\Surveys\Models\SurveyCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;
use Mystery\Categories\Models\Category;

class SurveysController extends Controller
{

    use CrudControllerTrait;

	protected function add(){
		$modelClass = self::getModelClass();
		$model =  app($modelClass);
		$schema = $model->getFormSchema($model->getFillable());
		$categories =   Category::all();
		return response()->view($this->getViewNamespace().'.form', ['schema' => $schema, 'categories'   =>  $categories]);
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$this->validate(app(Request::class), $model->getValidationRules());

		$request = \Request::all();

		if(isset($request['surveyCategories']))
		{
			$position = 0;
			foreach ($request['surveyCategories'] as $key => $category){
				$position++;
				$request['surveyCategories'][$key]['position'] = $position;
			}
		}

		$model = $model->saveRelated($request, ['surveyCategories']);
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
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
        $rules = $model->getValidationRules();
        $this->validate($request, $rules);

	    $model = app($modelClass)->saveRelated(\Request::all());

        if(\Request::ajax()){
            return $model;
        }else{
            return redirect()->back()->with('success', 'Added');
        }
    }

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', ['schema' => [
				'title' => [
					'ui:widget' => 'text',
					'label'=>'Title'
				],
			], 'data' => $results]);
		}

	}

}