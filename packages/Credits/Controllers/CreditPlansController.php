<?php

namespace Czone\Credits\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Credits\Models\CreditPlan;

class CreditPlansController extends Controller
{
    use CrudControllerTrait;
    static $_modelClass = CreditPlan::class;

    protected function userIndex()
    {
        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
            ->orderBy('amount')
            ->paginate();
        return response()->json($results);
    }

    public function adminIndex(){
        $results =  CreditPlan::select("credit_plan_id", "title","credits","amount")
            ->applyFilters(\Request::input('filters', []))
            ->orderBy('title')
            ->paginateSelect(["credit_plan_id", "title","credits","amount"])

        ;

        $model = app(CreditPlan::class);
        $formSchema = $model->getFormSchema(["title","credits","amount"], 'Add');
        $searchFormSchema = $model->getFormSchema(["title","credits","amount"], 'Search');
        return response()->json([
            'formSchema' => $formSchema,
            'searchFormSchema' => $searchFormSchema,
            'results' => $results
        ]);
    }


}