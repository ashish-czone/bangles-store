<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 23/2/18
 * Time: 6:01 PM
 */

namespace Czone\Core\Notifications\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Notifications\Models\NotificationTemplate;
use Illuminate\Http\Request;

class NotificationTemplatesController extends Controller {

	use CrudControllerTrait;

	public static $_modelClass = NotificationTemplate::class;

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
				'title' => [
				'ui:widget' => 'text'
			],], 'data' => $results]);
		}

	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);


		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model]);
	}

	protected function update($model)
	{

		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$this->validate(app(Request::class), $model->getValidationRules());
		$request = \Request::all();
		$request['body'] = html_entity_decode(\Request::input('body'));

		$model = $model->saveRelated($request);
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

	}

}