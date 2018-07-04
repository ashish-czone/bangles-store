<?php

namespace Czone\Credits\Traits;

use Czone\Credits\Models\CreditLog;
use Illuminate\Database\Eloquent\Relations\Relation;

trait HasCredits
{
    public static function bootHasCredits(){
        static::deleted(function (\Eloquent $model){
            $model->creditLogs->each->delete();
        });
    }


    public function creditLogs():Relation{
        return $this->hasMany(CreditLog::class);
    }

    public function creditsSum():Relation
    {
        return $this->hasOne(CreditLog::class)->selectRaw('SUM(credits) AS credits, user_id')->groupBy('user_id');
    }

    public function getCreditsSummedAttribute()
    {
        // if relation is not loaded already, let's do it first
        if ( ! array_key_exists('creditsSum', $this->relations))
            $this->load('creditsSum');

        $related = $this->getRelation('creditsSum');

        // then return the count directly
        return ($related) ? (int) $related->credits : 0;
    }

    public function getCreditsAttribute(){
        return $this->creditLogs()->sum('credits');
    }
}