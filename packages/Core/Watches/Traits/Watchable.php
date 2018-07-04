<?php

namespace Czone\Core\Watches\Traits;

use Czone\Core\Watches\Models\Watch;
use Illuminate\Support\Collection;

trait Watchable
{

    public static function bootWatchable(){
        static::deleted(function (\Eloquent $model){
            $model->watches->each->delete();
        });
    }

    public function watches(){
        return $this->morphMany(Watch::class, 'watchable');
    }

    public function authUserWatch(){

    	// \Auth::user()->getTable() throwing exception if user not logged in thats why put in condition
		    return $this->morphOne(Watch::class, 'watchable')->where('userable_id', \Auth::id())
		                ->where('userable_type', \Auth::user()->getTable());
	    
    }

    public function getAdditionalSubscribers(): Collection {
        return $this->watches->each(function ($item, $key) {
            return $item->userable;
        })->pluck('userable');
    }
}