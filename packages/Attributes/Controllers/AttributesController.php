<?php

namespace Czone\Attributes\Controllers;

use Czone\Attributes\Models\Attribute;
use Czone\Core\Api\CrudControllerTrait;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AttributesController extends Controller
{

    use CrudControllerTrait;

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::with('attributeValues')->findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['model' => $model]);
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		$rules = $model->getValidationRules();
		$rules['attributeValues.*.title'] = 'required';

		$this->validate(app(Request::class), $rules);

		$model = $model->saveRelated(\Request::all(), ['attributeValues']);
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
		$rules['attributeValues.*.title'] = 'required';
		$this->validate($request, $rules);

		$model = app(Attribute::class);
		$model = $model->saveRelated(\Request::except('_token'), ['attributeValues']);

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

}