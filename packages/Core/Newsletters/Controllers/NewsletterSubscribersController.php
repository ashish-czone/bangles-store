<?php

namespace Czone\Core\Newsletters\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Newsletters\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class NewsletterSubscribersController extends Controller
{

    use CrudControllerTrait;

	protected function edit($modelId)
	{
		// NOT IS USE NOW FOR ADMIN

		/*$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['model' => $model]);*/

		return redirect()->back();
	}

	protected function setStatus($model, $status)
	{
		$model = NewsletterSubscriber::findOrFail($model);

		$statusOptions = NewsletterSubscriber::getStatusOptions();
		if(array_key_exists($status, $statusOptions))
		{
			$model->status = $status;
			$model->save();
		}else{
			throw new CustomLogicException('Invalid Status');
		}

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Status Updated');
		}
	}

	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$rules = $model->getValidationRules();
		$this->validate(app(Request::class), $rules);
		$model = $model->saveRelated(\Request::all());
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		$query = $modelClass
			::applyFilters(\Request::input('filters', []))
			->select('newsletter_subscribers.*')
			->with('registration')
		;

		$results = $query
			->orderBy(\Request::input('sortBy', 'newsletter_subscribers.id'), \Request::input('sortDir', 'DESC'))
			->paginate();

		if(\Request::ajax() || \Request::wantsJson()){
			return $results;

		}else{

			return response()->view('newsletters::newsletter_subscribers.table', [
				'schema' => [
					/*'email' => [
						'ui:widget' => 'text'
					],
					'users.name' => [
						'name' => 'users.name',
						'label' => 'customer',
						'ui:widget' => 'text'
					],*/
					'id' => [
						'ui:widget' => 'range'
					]
				],
				'data' => $results
			]);
		}

	}
}