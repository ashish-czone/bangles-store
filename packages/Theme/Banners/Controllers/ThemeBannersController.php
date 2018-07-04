<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 20/2/18
 * Time: 5:05 PM
 */

namespace Czone\Theme\Banners\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Theme\Banners\Models\ThemeBanner;
use Illuminate\Http\Request;

class ThemeBannersController extends Controller {

	use CrudControllerTrait;

	public static $_modelClass = ThemeBanner::class;

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->with('image')
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view('theme_banners::table', ['schema' => [
				'status' => [
					'ui:widget' => 'select',
					'list' => ThemeBanner::getStatusOptions()
				],
				'top_text' => [
					'ui:widget' => 'text'
				],

				'center_text' => [
					'ui:widget' => 'text'
				]
			], 'data' => $results]);
		}

	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::with('image')->findOrFail($modelId);
		return response()->view('theme_banners::form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model, 'statusOptions' =>  ThemeBanner::getStatusOptions()]);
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
		$model = $model->saveRelated(\Request::all(), ['image']);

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

	protected function add(){
		$modelClass = self::getModelClass();
		$model =  app($modelClass);
		$schema = $model->getFormSchema($model->getFillable());
		return response()->view('theme_banners::form', ['schema' => $schema, 'statusOptions' =>  ThemeBanner::getStatusOptions()]);
	}
}