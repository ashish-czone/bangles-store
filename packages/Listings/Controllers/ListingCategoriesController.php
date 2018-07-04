<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 8/12/17
 * Time: 4:18 PM
 */

namespace Czone\Listings\Controllers;


use Czone\Core\Api\CrudControllerTrait;
use Czone\Listings\Models\ListingCategory;
use Illuminate\Http\Request;

class ListingCategoriesController
{
    use CrudControllerTrait;

    public static $_modelClass = ListingCategory::class;

    public function adminIndex(){
        $results =  ListingCategory::select("listing_category_id", "title", "file")
            ->applyFilters(\Request::input('filters', []))
            ->orderBy('title')
            ->withCount('listings')
            ->paginateSelect(["listing_category_id", "title", "file", "listings_count"])
        ;

        $model = app(ListingCategory::class);
        $formSchema = $model->getFormSchema(["title", "alias", "file"], 'Add');
        $searchFormSchema = $model->getFormSchema(["title"], 'Search');
        return response()->json([
            'formSchema' => $formSchema,
            'searchFormSchema' => $searchFormSchema,
            'results' => $results
        ]);
    }

    public function adminUpdate(\Eloquent $model, Request $request)
    {
        $rules = $model->getValidationRules();
        $rules['alias'] = 'required|unique:listing_categories,alias,'.$model->getKey().','.$model->getKeyName();
        $this->validate($request, $rules);
        $model = $model->saveRelated(\Request::all());
        return response()->json($model);
    }
}