<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 17/4/18
 * Time: 4:49 PM
 */

namespace Czone\Surveys\Controllers;


use Czone\Core\Api\CrudControllerTrait;
use Czone\Surveys\Models\SurveyCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException;

class SurveyCategoriesController extends Controller {

	use CrudControllerTrait;

	static $_modelClass = SurveyCategory::class;

	protected function delete($model)
	{

		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		$url = url('admin/surveys/survey_categories/add?survey_id='.$model->survey_id);

		$resp = $model->delete();

		if(\Request::ajax() || \Request::wantsJson()){
			return $url;
		}else{
			return redirect($url)->with('success', 'Record was deleted');
		}
	}


	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::where('id', $modelId)->firstOrFail();

		$model = $modelClass::with(['category.questions', 'surveyQuestions' => function($query){
			$query->with('question')
				->orderBy('position');
		}])
					->findOrFail($modelId);

		$surveyCategories = SurveyCategory::with('category')
		                                  ->where('survey_id', $model->survey_id)
										  ->orderBy('position', 'asc')
		                                  ->get()
		;

		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model, 'surveyCategories' =>  $surveyCategories]);

	}

	protected function add(){
		$modelClass = self::getModelClass();
		$model =  app($modelClass);
		$schema = $model->getFormSchema($model->getFillable());
		$surveyCategories = SurveyCategory::with('category')
			->where('survey_id', \Request::input('survey_id'))
			->orderBy('position', 'asc')
			->get()
			;
		return response()->view($this->getViewNamespace().'.form', compact('surveyCategories'));
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$request = app(Request::class);
		$this->validate($request, $model->getValidationRules(['surveyQuestions']));

		if(SurveyCategory::where('survey_id', $request->input('survey_id'))->where('category_id', $request->input('category_id'))->where('id', '<>', $model->getKey())->first())
		{
			throw ValidationException::withMessages(['category_id'  =>  'Category already added for this survey']);
		}

		$request = \Request::all();

		if(isset($request['surveyQuestions']))
		{
			$position = 0;
			foreach ($request['surveyQuestions'] as $key => $category){
				$position++;
				$request['surveyQuestions'][$key]['position'] = $position;
			}
		}

		$model = $model->saveRelated($request, ['surveyQuestions']);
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
		$surveyCategory = app(SurveyCategory::class);
		$surveyCategory->fill(\Request::all());
		$request = app(Request::class);
		$rules = $surveyCategory->getValidationRules(['surveyQuestions']);
		//$rules = array_merge($rules, ['surveyQuestions'   =>  'required|array|min:1']);
		$this->validate($request, $rules);

		if(SurveyCategory::where('survey_id', $request->input('survey_id'))->where('category_id', $request->input('category_id'))->first())
		{
			throw ValidationException::withMessages(['category_id'  =>  'Category already added for this survey']);
		}

		$surveyCategory = app(SurveyCategory::class)->saveRelated(\Request::all());

		if(\Request::ajax()){
				return $surveyCategory;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

}