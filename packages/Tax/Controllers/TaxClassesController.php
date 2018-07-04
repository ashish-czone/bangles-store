<?php

namespace Czone\Tax\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Tax\Models\TaxRule;
use Illuminate\Routing\Controller;

class TaxClassesController extends Controller
{

    use CrudControllerTrait;

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->paginate();

		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', [
					'schema' => [
						'title' => [
							'ui:widget' => 'text'
						],
						'hsn_code' => [
							'ui:widget' => 'text'
						]
					],
					'data' => $results
				]
			);
		}

	}

}