<?php

namespace Czone\Credits\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Credits\Models\CreditLog;
use Czone\Credits\Models\CreditPlan;
use Czone\Sales\Models\Order;
use Czone\Sales\Models\OrderItem;

class CreditLogsController extends Controller
{
    use CrudControllerTrait;

    static $_modelClass = CreditLog::class;

    public function createOrder(){
        $creditPlan = CreditPlan::findOrFail(\Request::input('credit_plan_id'));

        $order = app(Order::class);
        $order->user_id = \Auth::id();
        $order->status = Order::STATUS_PLACED;
        $order->total = $creditPlan->amount;
        $order->save();

        $orderItem = app(OrderItem::class);
        $orderItem->orderable_id = $creditPlan->getKey();
        $orderItem->orderable_type = 'credit_plans';
        $orderItem->title = $creditPlan->title;
        $orderItem->order_id = $order->getKey();
        $orderItem->price = $creditPlan->amount;
        $orderItem->quantity = 1;
        $orderItem->save();

        return response()->json($order);
    }


    public function adminIndex(){
        $results =  CreditLog::select("credit_log_id", "user_id","credits","created_at")
            ->applyFilters(\Request::input('filters', []))
            ->with('user')
            ->orderBy('credit_logs.updated_at', 'desc')
            ->paginateSelect(["credit_log_id", "user.name","credits","created_at"])

        ;

        $model = app(CreditLog::class);
        $formSchema = $model->getFormSchema(["user_id","credits"], 'Add');
        $searchFormSchema = $model->getFormSchema(["user_id","credits"], 'Search');
        return response()->json([
            'formSchema' => $formSchema,
            'searchFormSchema' => $searchFormSchema,
            'results' => $results
        ]);
    }
}