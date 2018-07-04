<?php

namespace Czone\Subscriptions\Traits;

use Carbon\Carbon;
use Czone\Subscriptions\Models\Subscription;
use Illuminate\Database\Eloquent\Builder;

trait HasSubscriptions
{

    public static function bootCanSubscribe(){
        static::deleted(function (\Eloquent $model){
            $model->subscriptions->each->delete();
        });
    }

    public function subscriptions(){
        return $this->hasMany(Subscription::class);
    }

    public function getExpiryDate($subscriptionType){
        return $end_date = Subscription::select('end_date')
            ->where('user_id', $this->getKey())
            ->whereHas('subscriptionPlan', function ($query) use ($subscriptionType) {
                $query->where('subscription_type', $subscriptionType)
                    ->where('end_date', '>=', Carbon::now()->toDateTimeString())
                ;
            })
            ->orderByDesc('end_date')
            ->first()
            //->pluck('end_date')
            ;
    }

    public function hasSubscription(string $subscriptionType){
        $query = $this->subscriptions()->isActive()
            ->whereHas('SubscriptionPlan', function ($query) use($subscriptionType){
                $query->where('subscription_type', $subscriptionType);
            });

        return $query->first();
    }

    public function scopeHasActiveSubscription(Builder $builder, string $subscriptionType, $carbon = null){
        $carbon = !$carbon? Carbon::now(): $carbon;
        return $builder->whereHas('subscriptions', function ($query) use($carbon, $subscriptionType){
            $query->where('start_date', '<', $carbon->toDateTimeString())
                ->where('end_date', '>', $carbon->toDateTimeString())
                ->whereHas('subscriptionPlan', function ($query) use($subscriptionType){
                    $query->where('subscription_type', $subscriptionType);
                });

        });

    }
}