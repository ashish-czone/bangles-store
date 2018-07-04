<?php

namespace Czone\Tax\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Tax\Models\TaxClass;
use Czone\Tax\Models\TaxRule;
use Illuminate\Routing\Controller;

class TaxRulesController extends Controller
{

    use CrudControllerTrait;

	public static $_modelClass = TaxRule::class;

	protected function add(){
		$modelClass = self::getModelClass();
		$model =  app($modelClass);
		$schema = $model->getFormSchema($model->getFillable());

		$taxClasses = TaxClass::all();
		return response()->view($this->getViewNamespace().'.form', ['schema' => $schema, 'taxClasses' => $taxClasses]);
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);
		$taxClasses = TaxClass::all();
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model, 'taxClasses' => $taxClasses]);
	}


	public function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', ['schema' => [
				'title' => [
					'ui:widget' => 'text'
				],
				'rate' => [
					'ui:widget' => 'text'
				]
			], 'data' => $results]);
		}

	}
}