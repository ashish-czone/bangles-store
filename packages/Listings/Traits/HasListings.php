<?php

namespace Czone\Listings\Traits;

use Czone\Listings\Models\Listing;

trait HasListings
{

    public static function bootHasListings(){
        static::deleted(function (\Eloquent $model){
            $model->listings->each->delete();
        });
    }

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

}