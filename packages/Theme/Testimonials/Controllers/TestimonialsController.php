<?php

namespace Czone\Theme\Testimonials\Controllers;

use Illuminate\Http\Request;

class TestimonialsController extends \App\Http\Controllers\Controller {

	use \Czone\Core\Api\CrudControllerTrait;

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::with('image')->findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model]);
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
		$model = app($modelClass)->saveRelated(\Request::all(), ['image']);

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$this->validate(app(Request::class), $model->getValidationRules());
		$model = $model->saveRelated(\Request::all(), ['image']);
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

	}


}