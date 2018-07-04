<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 5/3/18
 * Time: 11:37 AM
 */

namespace Czone\Sales\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Sales\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodsController extends Controller {

	use CrudControllerTrait;

	protected function getViewNamespace():string {
		//return 'crud::';
		return 'sales::payment_methods';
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
		$model = app($modelClass)->saveRelated(\Request::all(), ['image', 'paymentMethodProcessors']);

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
		$model = $model->saveRelated(\Request::all(), ['image', 'paymentMethodProcessors']);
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
		return response()->view($this->getViewNamespace().'.form', ['schema' => $schema, 'statusOptions'  =>  PaymentMethod::getStatusOptions()]);
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::with(['image', 'paymentMethodProcessors'])->findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model, 'statusOptions'  =>  PaymentMethod::getStatusOptions()]);
	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->with(['image', 'paymentMethodProcessors'])
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', ['schema' => [
				'title' =>  [
					'ui:widget' => 'text'
				],
				'status'   =>  [
					'ui:widget' =>  'select',
					'list'      =>  PaymentMethod::getStatusOptions()
				]
			], 'data' => $results]);
		}

	}
}