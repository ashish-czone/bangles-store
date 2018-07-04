<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 18/6/18
 * Time: 12:59 PM
 */

namespace Czone\Theme\ParallaxBanners\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Illuminate\Http\Request;

class ParallaxBannersController extends Controller {

		use CrudControllerTrait;

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::with('image')->findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model]);
	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->with('image')
			->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
			->paginate();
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