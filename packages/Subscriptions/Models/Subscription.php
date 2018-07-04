<?php

namespace Czone\Subscriptions\Models;


use Carbon\Carbon;
use Czone\Core\Api\Traits\HasScheduledEvents;
use Czone\Core\Users\Models\User;
use Czone\Sales\Traits\Orderable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class Subscription extends \Czone\Subscriptions\Models\Generated\Subscription
{

    use HasScheduledEvents;

    protected $table = 'subscriptions';
    protected $primaryKey = 'subscription_id';

    protected $casts = [
        'user_id' => 'reference.users',
        "subscription_plan_id"=>'reference.subscription_plans'
    ];

    protected $rules = [
        "user_id"   =>  'required'
    ];


    //protected $fillable = ['subscription_plan_id', 'user_id', 'start_date', 'end_date'];

    public static function boot()
    {
        parent::boot();
        static::registerModelEvent('expired', function (Subscription $subscription){
            if($subscription->getScheduledEvent()->getInterval() == 0){

            }
        });

        static::creating(function(Subscription $subscription){
            $subscriptionPlan = SubscriptionPlan::findOrFail($subscription->subscription_plan_id);

            $end_date = User::find($subscription->user_id)->getExpiryDate($subscriptionPlan->subscription_type);
            $startDate = ($end_date && $end_date->end_date)? new Carbon($end_date->end_date): Carbon::now();
            $subscription->start_date = $startDate->toDateTimeString();
            $subscription->end_date = $endDate = $subscription->getExpiry($startDate, $subscriptionPlan->duration, $subscriptionPlan->duration_type);
        });
    }



    public function getExpiry(Carbon $start_date, int $duration, string $duration_type){
        $methodName = 'add'.ucfirst($duration_type);
        return $start_date->{$methodName}($duration);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function subscriptionPlan(){
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id', 'subscription_plan_id');
    }

    public function scopeIsActive(Builder $builder, Carbon $carbon = null){
        if(!$carbon){
            $carbon = Carbon::now();
        }
        return $builder
            ->where('start_date', '<', $carbon->toDateTimeString())
            ->where('end_date', '>', $carbon->toDateTimeString())
            ;
    }

    public static function getActiveSubscriptions(int $userId):Collection {
        return static::with('subscriptionPlan')->where('user_id', $userId)->isActive()->get();
    }

    public static function getActiveSubscriptionTypes(int $userId):Collection{
        return static::getActiveSubscriptions($userId)->pluck('subscriptionPlan.subscription_type');
    }

    public function getScheduledEventsFieldMap(): array
    {
        return [
            'expired' => [
                'field' => 'end_date',
                'intervals' => [-2, 0]
            ]
        ];
    }


}