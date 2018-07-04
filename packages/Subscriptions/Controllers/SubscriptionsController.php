<?php

namespace Czone\Subscriptions\Controllers;

use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Sales\Models\Order;
use Czone\Sales\Models\OrderItem;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Models\SubscriptionPlan;

class SubscriptionsController extends Controller
{
    use CrudControllerTrait;

    static $_modelClass = Subscription::class;

    public function createOrder(){
        $subscriptionPlan = SubscriptionPlan::findOrFail(\Request::input('subscription_plan_id'));

        $order = app(Order::class);
        $order->user_id = \Auth::id();
        $order->status = Order::STATUS_PLACED;
        $order->total = $subscriptionPlan->amount;
        $order->save();

        $orderItem = app(OrderItem::class);
        $orderItem->orderable_id = $subscriptionPlan->getKey();
        $orderItem->orderable_type = 'subscription_plans';
        $orderItem->title = $subscriptionPlan->title;
        $orderItem->order_id = $order->getKey();
        $orderItem->price = $subscriptionPlan->amount;
        $orderItem->quantity = 1;
        $orderItem->save();

        return response()->json($order);
    }

    public function adminIndex(){
        $results =  Subscription::select("subscription_id","subscription_plan_id","user_id","start_date","end_date")
            ->applyFilters(\Request::input('filters', []))
            ->with(['user:name,id', 'subscriptionPlan:title,subscription_plan_id'])
            ->paginateSelect(["subscription_id", "subscription_plan.title","user.name","start_date","end_date"])
        ;

        $model = app(Subscription::class);
        $formSchema = $model->getFormSchema(["user_id", 'subscription_plan_id'], 'Add');
        $searchFormSchema = $model->getFormSchema(["user_id","start_date","end_date"], 'Search');
        return response()->json([
            'formSchema' => $formSchema,
            'searchFormSchema' => $searchFormSchema,
            'results' => $results
        ]);
    }
}