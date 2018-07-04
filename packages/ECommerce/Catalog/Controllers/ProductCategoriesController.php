<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 09/01/18
 * Time: 8:14 PM
 */

namespace Czone\ECommerce\Catalog\Controllers;


use Czone\Core\Api\CrudControllerTrait;
use Czone\ECommerce\Catalog\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductCategoriesController extends Controller
{

    use CrudControllerTrait;

    protected function index()
    {
        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
	        ->with('category_image')
            ->orderBy('title')
            ->where('parent_id', 0)
            ->get()
            ;

        $children = ProductCategory::getChildrenFromCollection($results);

        if(\Request::ajax() || \Request::wantsJson()){
            return $children;
        }else{
            $model =  app($modelClass);
            return response()->view('catalog::product_categories.table', ['schema' => $model->getFormSchema($model->getFillable(), 'Search'), 'data' => $children]);
        }

    }

    protected function add(){
        $modelClass = self::getModelClass();
        $model =  app($modelClass);
        $categories = ProductCategory::getChildrenFromCollection();
        $categories = ProductCategory::friendlyTitle($categories);
        return response()->view('catalog::product_categories.form', compact('categories'));
    }

    protected function edit($modelId)
    {
        $modelClass = self::getModelClass();
        $model = $modelClass::with('category_image')->findOrFail($modelId);
        $categories = ProductCategory::getChildrenFromCollection();
        $categories = ProductCategory::friendlyTitle($categories);
        $categoryOptionAttributes = [];
        foreach ($categories as $item){
            if(stristr($item->path, $model->id.'/') || $item->id == $model->id){
                $categoryOptionAttributes[$item->id] = ['disabled' => true];
            }
        };
        //dd($categoryOptionAttributes);
        return response()->view('catalog::product_categories.form', compact('categories', 'model', 'categoryOptionAttributes'));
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
		$model = app($modelClass)->saveRelated(\Request::all(), ['category_image']);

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
		$model = $model->saveRelated(\Request::all(), ['category_image']);
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

	}


}