<?php

namespace Czone\Subscriptions\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Subscriptions\Models\SubscriptionPlan;

class SubscriptionPlansController extends Controller
{
    use CrudControllerTrait;
    static $_modelClass = SubscriptionPlan::class;

    public function adminIndex(){
        $results =  SubscriptionPlan::select("subscription_plan_id", "title","description","duration_type","duration","amount","created_by","subscription_type")
            ->applyFilters(\Request::input('filters', []))
            ->orderBy('amount')
            ->paginateSelect(["subscription_plan_id", "title","duration_type","duration","amount","subscription_type"])
        ;

        $model = app(SubscriptionPlan::class);
        $formSchema = $model->getFormSchema(["title","description","duration_type","duration","amount","subscription_type"], 'Add');
        $searchFormSchema = $model->getFormSchema(["title","duration_type","duration","amount","subscription_type"], 'Search');
        return response()->json([
            'formSchema' => $formSchema,
            'searchFormSchema' => $searchFormSchema,
            'results' => $results
        ]);
    }



}