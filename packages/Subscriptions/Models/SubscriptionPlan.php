<?php

namespace Czone\Subscriptions\Models;

use Carbon\Carbon;
use Czone\Sales\Models\Order;
use Czone\Sales\Traits\Orderable;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends \Czone\Subscriptions\Models\Generated\SubscriptionPlan
{

    use Orderable;

    const DURATION_TYPE_DAYS = 'days';
    const DURATION_TYPE_WEEKS = 'weeks';
    const DURATION_TYPE_MONTHS = 'months';
    const DURATION_TYPE_YEARS = 'years';

    protected $table = 'subscription_plans';
    protected $primaryKey = 'subscription_plan_id';

    protected $rules = [
        'title' =>  'required',
        'duration_type' =>  'required',
        'duration'  => 'required',
        'amount'    =>  'required'
    ];

    protected $casts = [
        'duration' => 'float',
        'amount' => 'float'
    ];

    //subscription_type would be determine the type of subscription- Advertiser or Member.
    //subscription_type could double up as a role that gets assigned to the user. This enables us to grant permissions on the basis of subscription type.

    //protected $fillable = ['title', 'description', 'duration_type', 'duration', 'amount', 'created_by', 'subscription_type'];

    public function getSubscription_typeOptions(){
        return [
            'advertisers' => 'Advertisers',
            'companies' => 'Companies',
            'customers' =>  'Customers'
        ];
    }

    public function onPaymentReceived(Order $order)
    {

        /**
         * @var $subscription Subscription
         */
        $subscription = app(Subscription::class);
        $subscription->subscription_plan_id = $this->getKey();
        $subscription->user_id = $order->user_id;

        $subscription->save();
    }

    protected function getDurationTypes():array {
        return [
            static::DURATION_TYPE_DAYS => 'Days',
            static::DURATION_TYPE_WEEKS => 'Weeks',
            static::DURATION_TYPE_MONTHS => 'Months',
            static::DURATION_TYPE_YEARS => 'Years',
        ];
    }

    public function getDuration_typeOptions()
    {
        return $this->getDurationTypes();
    }



}