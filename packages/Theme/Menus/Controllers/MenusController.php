<?php

namespace Czone\Theme\Menus\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;

class MenusController extends Controller {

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
			return response()->view($this->getViewNamespace().'.table', ['schema' => [
				'title' =>  ['ui:widget'    =>  'text']
			], 'data' => $results]);
		}

	}

}