<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 25/1/18
 * Time: 11:32 AM
 */

namespace Czone\Core\Currencies\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Currencies\Models\Currency;
use Illuminate\Http\Request;

class CurrenciesController extends Controller {

	use CrudControllerTrait;

	public static $_modelClass = Currency::class;

	public function adminIndex(){
		$results =  Currency::select('currency_id', "currency_code", "symbol","title")
		                     ->applyFilters(\Request::input('filters', []))
		                     ->orderBy('title')
		                     ->paginateSelect(['currency_id', "currency_code", "symbol","title"])

		;

		$model = app(Currency::class);
		$formSchema = $model->getFormSchema(["currency_code", "symbol","title"], 'Add');
		$searchFormSchema = $model->getFormSchema(["currency_code", "title"], 'Search');
		return response()->json([
			'formSchema' => $formSchema,
			'searchFormSchema' => $searchFormSchema,
			'results' => $results
		]);
	}

	protected function adminUpdate(\Eloquent $model, Request $request)
	{
		$rules = $model->getValidationRules();

		$rules["currency_code"] =  $rules["currency_code"].','.$model->getKey().','.$model->getKeyName();
		$rules["symbol"]    =  $rules["symbol"].','.$model->getKey().','.$model->getKeyName();
		$rules["title"]     =  $rules["title"].','.$model->getKey().','.$model->getKeyName();

		$this->validate($request, $rules);
		$model = $model->saveRelated($request->all());
		return response()->json($model);
	}
}