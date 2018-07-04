<?php

namespace Czone\Core\Reports\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Reports\Models\ReportedItem;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public static $_modelClass = ReportedItem::class;

    use CrudControllerTrait;

    protected function userSave(Request $request)
    {
        /**
         * @var $model \Eloquent
         */
        $modelClass = self::getModelClass();
        $model = app($modelClass);
        $model->fill($request->all());
        $rules = $model->getValidationRules();
        $this->validate($request, $rules);
        $alreadyReported = ReportedItem::where("reportable_id", $request->input('reportable_id'))
                            ->where("reportable_type", $request->input('reportable_type'))
                            ->where('user_id', \Auth::id())
                            ->where('status', ReportedItem::STATUS_UNDER_REVIEW)
                            ->first()
            ;
        if($alreadyReported)
        {
            throw new \Exception('You have already reported this item');
        }

        $model->user_id = \Auth::id();
        $model = $model->saveRelated(\Request::all());

        return response()->json($model);
    }

    public function adminIndex(){
        $results =  ReportedItem::select("reported_item_id", "reportable_id","reportable_type","user_id","created_at","updated_at")
            ->applyFilters(\Request::input('filters', []))
            ->with('user:name,id')
            ->paginateSelect(["reported_item_id", "reportable_id","reportable_type","user.name","created_at","updated_at"])
        ;

        $model = app(ReportedItem::class);
        $formSchema = $model->getFormSchema(["reportable_id","reportable_type","user_id"], 'Add');
        $searchFormSchema = $model->getFormSchema(["reportable_id","reportable_type","user_id","created_at","updated_at"], 'Search');
        return response()->json([
            'formSchema' => $formSchema,
            'searchFormSchema' => $searchFormSchema,
            'results' => $results
        ]);
    }
}