<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 14/02/18
 * Time: 5:40 PM
 */

namespace Czone\Core\Newsletters\Controllers;


use Czone\Core\Api\CrudControllerTrait;
use Illuminate\Routing\Controller;

class NewsletterTemplatesController extends Controller
{
    use CrudControllerTrait;

	protected function getViewNamespace():string
	{
		return 'newsletters::newsletter_templates';
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['model' => $model]);
	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', [
				'schema' => [
					'subject' => [
						'ui:widget' => 'text'
					],
					'sender_email' => [
						'ui:widget' => 'text'
					],
					'id' => [
						'ui:widget' => 'range'
					]
				],
				'data' => $results
			]);
		}

	}

}